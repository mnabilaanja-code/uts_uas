<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\StoreWasteSubmissionRequest;
use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WasteSubmissionController extends Controller
{
    /**
     * Display the peserta dashboard with waste submission form, charts, and recent history.
     */
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $baseQuery = $user->wasteSubmissions();

        $submissions = (clone $baseQuery)
            ->latest()
            ->take(5)
            ->get();

        $chartStats = [
            'total' => (clone $baseQuery)->count(),
            'botol' => (clone $baseQuery)->where('waste_type', WasteSubmission::TYPE_BOTOL)->count(),
            'kaleng' => (clone $baseQuery)->where('waste_type', WasteSubmission::TYPE_KALENG)->count(),
            'pending' => (clone $baseQuery)->where('status', WasteSubmission::STATUS_PENDING)->count(),
            'approved' => (clone $baseQuery)->where('status', WasteSubmission::STATUS_APPROVED)->count(),
            'rejected' => (clone $baseQuery)->where('status', WasteSubmission::STATUS_REJECTED)->count(),
            'points' => (int) (clone $baseQuery)
                ->where('status', WasteSubmission::STATUS_APPROVED)
                ->sum('points_earned'),
        ];

        return view('dashboard.peserta', [
            'submissions' => $submissions,
            'chartStats' => $chartStats,
        ]);
    }

    /**
     * Display the complete submission history scoped strictly to the logged-in peserta.
     */
    public function history(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $baseQuery = $user->wasteSubmissions();

        $submissions = (clone $baseQuery)
            ->latest()
            ->paginate(10);

        $summary = [
            'total' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('status', WasteSubmission::STATUS_PENDING)->count(),
            'approved' => (clone $baseQuery)->where('status', WasteSubmission::STATUS_APPROVED)->count(),
            'points' => (int) (clone $baseQuery)
                ->where('status', WasteSubmission::STATUS_APPROVED)
                ->sum('points_earned'),
        ];

        return view('peserta.submissions.index', [
            'submissions' => $submissions,
            'summary' => $summary,
        ]);
    }

    /**
     * Store a new waste submission created by the authenticated peserta.
     */
    public function store(StoreWasteSubmissionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $isBotol = $validated['waste_type'] === WasteSubmission::TYPE_BOTOL;
        $weightGrams = $isBotol ? null : (int) $validated['weight_grams'];

        /** @var User $user */
        $user = Auth::user();

        $user->wasteSubmissions()->create([
            'waste_type' => $validated['waste_type'],
            'quantity' => $isBotol ? (int) $validated['quantity'] : null,
            'weight_grams' => $weightGrams,
            'weight_kg' => $weightGrams !== null ? round($weightGrams / 1000, 2) : null,
            'points_earned' => 0,
            'status' => WasteSubmission::STATUS_PENDING,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('peserta.submissions.index')
            ->with('status', 'Setoran limbah berhasil dikirim dan menunggu verifikasi admin.');
    }
}
