<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApproveWasteSubmissionRequest;
use App\Http\Requests\Admin\GradeWasteSubmissionRequest;
use App\Http\Requests\Admin\RejectWasteSubmissionRequest;
use App\Models\User;
use App\Models\WasteSubmission;
use App\Services\PointCalculatorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WasteSubmissionController extends Controller
{
    /**
     * Display the complete submission history table for admin with status and type filters.
     */
    public function history(Request $request): View
    {
        $selectedStatus = $request->query('status');
        if (! in_array($selectedStatus, WasteSubmission::STATUSES, true)) {
            $selectedStatus = null;
        }

        $selectedType = $request->query('waste_type');
        if (! in_array($selectedType, WasteSubmission::TYPES, true)) {
            $selectedType = null;
        }

        $submissions = WasteSubmission::query()
            ->with(['user', 'verifier'])
            ->forStatus($selectedStatus)
            ->forWasteType($selectedType)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => WasteSubmission::count(),
            'pending' => WasteSubmission::where('status', WasteSubmission::STATUS_PENDING)->count(),
            'approved' => WasteSubmission::where('status', WasteSubmission::STATUS_APPROVED)->count(),
            'rejected' => WasteSubmission::where('status', WasteSubmission::STATUS_REJECTED)->count(),
        ];

        return view('admin.submissions.history', [
            'submissions' => $submissions,
            'counts' => $counts,
            'selectedStatus' => $selectedStatus,
            'selectedType' => $selectedType,
        ]);
    }

    /**
     * Display the list of pending waste submissions awaiting admin verification.
     */
    public function index(Request $request): View
    {
        $selectedType = $request->query('waste_type');
        if (! in_array($selectedType, WasteSubmission::TYPES, true)) {
            $selectedType = null;
        }

        $pendingBaseQuery = WasteSubmission::query()
            ->where('status', WasteSubmission::STATUS_PENDING);

        $submissions = (clone $pendingBaseQuery)
            ->with('user')
            ->forWasteType($selectedType)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total_pending' => (clone $pendingBaseQuery)->count(),
            'botol_pending' => (clone $pendingBaseQuery)->where('waste_type', WasteSubmission::TYPE_BOTOL)->count(),
            'kaleng_pending' => (clone $pendingBaseQuery)->where('waste_type', WasteSubmission::TYPE_KALENG)->count(),
        ];

        return view('admin.submissions.pending', [
            'submissions' => $submissions,
            'summary' => $summary,
            'selectedType' => $selectedType,
        ]);
    }

    /**
     * Display the detail and grading page for a single waste submission.
     */
    public function show(WasteSubmission $submission, PointCalculatorService $pointCalculator): View
    {
        $submission->load(['user', 'verifier']);

        $estimatedPoints = $submission->grade !== null
            ? $pointCalculator->calculate($submission)
            : null;

        return view('admin.submissions.show', [
            'submission' => $submission,
            'estimatedPoints' => $estimatedPoints,
        ]);
    }

    /**
     * Save admin grade (A-D) and actual quantity/weight adjustments for a pending submission.
     */
    public function grade(GradeWasteSubmissionRequest $request, WasteSubmission $submission): RedirectResponse
    {
        if ($submission->status !== WasteSubmission::STATUS_PENDING) {
            return redirect()
                ->route('admin.submissions.show', $submission)
                ->with('error', 'Setoran yang sudah diverifikasi tidak dapat diubah grade maupun data aktualnya.');
        }

        $validated = $request->validated();
        $isBotol = $submission->waste_type === WasteSubmission::TYPE_BOTOL;

        $submission->update([
            'grade' => $validated['grade'],
            'actual_quantity' => $isBotol ? (int) $validated['actual_quantity'] : null,
            'actual_weight_grams' => $isBotol ? null : (int) $validated['actual_weight_grams'],
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.submissions.show', $submission)
            ->with('success', "Grade {$submission->grade} dan data aktual berhasil disimpan.");
    }

    /**
     * Approve a pending submission, calculate points automatically, and credit peserta balance transactionally.
     */
    public function approve(
        ApproveWasteSubmissionRequest $request,
        WasteSubmission $submission,
        PointCalculatorService $pointCalculator
    ): RedirectResponse {
        $inlineValidated = $request->hasInlineGrading() ? $request->validated() : null;
        $notesValidated = $request->validated();

        $result = DB::transaction(function () use ($submission, $inlineValidated, $notesValidated, $pointCalculator): array {
            /** @var WasteSubmission $lockedSubmission */
            $lockedSubmission = WasteSubmission::query()
                ->whereKey($submission->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSubmission->status !== WasteSubmission::STATUS_PENDING) {
                return ['ok' => false, 'message' => 'Setoran ini sudah diverifikasi sebelumnya.'];
            }

            if ($inlineValidated !== null) {
                $isBotol = $lockedSubmission->waste_type === WasteSubmission::TYPE_BOTOL;
                $lockedSubmission->grade = $inlineValidated['grade'];
                $lockedSubmission->actual_quantity = $isBotol ? (int) $inlineValidated['actual_quantity'] : null;
                $lockedSubmission->actual_weight_grams = $isBotol ? null : (int) $inlineValidated['actual_weight_grams'];
                $lockedSubmission->admin_notes = $inlineValidated['admin_notes'] ?? $lockedSubmission->admin_notes;
            }

            if (! is_string($lockedSubmission->grade) || ! in_array($lockedSubmission->grade, WasteSubmission::GRADES, true)) {
                return ['ok' => false, 'message' => 'Tentukan dan simpan Grade (A, B, C, atau D) terlebih dahulu sebelum menyetujui setoran.'];
            }

            if ($inlineValidated === null && filled($notesValidated['admin_notes'] ?? null)) {
                $lockedSubmission->admin_notes = trim((string) $notesValidated['admin_notes']);
            }

            $points = $pointCalculator->calculate($lockedSubmission);

            $lockedSubmission->points_earned = $points;
            $lockedSubmission->status = WasteSubmission::STATUS_APPROVED;
            $lockedSubmission->verified_by = Auth::id();
            $lockedSubmission->verified_at = now();
            $lockedSubmission->save();

            /** @var User $peserta */
            $peserta = User::query()
                ->whereKey($lockedSubmission->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            $peserta->increment('points_balance', $points);

            return [
                'ok' => true,
                'points' => $points,
                'peserta_name' => $peserta->name,
            ];
        });

        if (! $result['ok']) {
            return redirect()
                ->route('admin.submissions.show', $submission)
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('admin.submissions.pending')
            ->with('success', "Setoran #{$submission->id} disetujui. {$result['points']} poin ditambahkan ke saldo {$result['peserta_name']}.");
    }

    /**
     * Reject a pending submission inside a database transaction without awarding points.
     */
    public function reject(RejectWasteSubmissionRequest $request, WasteSubmission $submission): RedirectResponse
    {
        $validated = $request->validated();

        $rejected = DB::transaction(function () use ($submission, $validated): bool {
            /** @var WasteSubmission $lockedSubmission */
            $lockedSubmission = WasteSubmission::query()
                ->whereKey($submission->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedSubmission->status !== WasteSubmission::STATUS_PENDING) {
                return false;
            }

            $lockedSubmission->update([
                'status' => WasteSubmission::STATUS_REJECTED,
                'points_earned' => 0,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'admin_notes' => $validated['admin_notes'] ?? $lockedSubmission->admin_notes,
            ]);

            return true;
        });

        if (! $rejected) {
            return redirect()
                ->route('admin.submissions.show', $submission)
                ->with('error', 'Setoran ini sudah diverifikasi sebelumnya.');
        }

        return redirect()
            ->route('admin.submissions.pending')
            ->with('success', "Setoran #{$submission->id} telah ditolak.");
    }
}
