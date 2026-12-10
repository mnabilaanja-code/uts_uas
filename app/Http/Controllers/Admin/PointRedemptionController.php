<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProcessPointRedemptionRequest;
use App\Models\PointRedemption;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PointRedemptionController extends Controller
{
    /**
     * Display the point redemption management page for admins.
     */
    public function index(Request $request): View
    {
        $allowedStatuses = [
            PointRedemption::STATUS_PENDING,
            PointRedemption::STATUS_COMPLETED,
            PointRedemption::STATUS_REJECTED,
        ];

        $selectedStatus = $request->query('status');
        if (! in_array($selectedStatus, $allowedStatuses, true)) {
            $selectedStatus = null;
        }

        $redemptions = PointRedemption::query()
            ->with(['user', 'processor'])
            ->when($selectedStatus !== null, fn ($query) => $query->where('status', $selectedStatus))
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total' => PointRedemption::count(),
            'pending' => PointRedemption::where('status', PointRedemption::STATUS_PENDING)->count(),
            'completed' => PointRedemption::where('status', PointRedemption::STATUS_COMPLETED)->count(),
            'rejected' => PointRedemption::where('status', PointRedemption::STATUS_REJECTED)->count(),
            'completed_rupiah' => (int) PointRedemption::where('status', PointRedemption::STATUS_COMPLETED)->sum('rupiah_amount'),
        ];

        return view('admin.redemptions.index', [
            'redemptions' => $redemptions,
            'summary' => $summary,
            'selectedStatus' => $selectedStatus,
        ]);
    }

    /**
     * Approve and mark a pending point redemption as completed.
     */
    public function complete(ProcessPointRedemptionRequest $request, PointRedemption $redemption): RedirectResponse
    {
        $validated = $request->validated();

        $completed = DB::transaction(function () use ($redemption, $validated): bool {
            /** @var PointRedemption $lockedRedemption */
            $lockedRedemption = PointRedemption::query()
                ->whereKey($redemption->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRedemption->status !== PointRedemption::STATUS_PENDING) {
                return false;
            }

            $lockedRedemption->update([
                'status' => PointRedemption::STATUS_COMPLETED,
                'processed_by' => Auth::id(),
                'processed_at' => now(),
                'admin_notes' => $validated['admin_notes'] ?? $lockedRedemption->admin_notes,
            ]);

            return true;
        });

        if (! $completed) {
            return redirect()
                ->route('admin.redemptions.index')
                ->with('error', 'Pengajuan penukaran ini sudah diproses sebelumnya.');
        }

        return redirect()
            ->route('admin.redemptions.index')
            ->with('success', "Pencairan penukaran #{$redemption->id} ({$redemption->formattedRupiah()}) disetujui (completed).");
    }

    /**
     * Reject a pending point redemption and automatically refund the deducted points to peserta balance.
     */
    public function reject(ProcessPointRedemptionRequest $request, PointRedemption $redemption): RedirectResponse
    {
        $validated = $request->validated();

        $result = DB::transaction(function () use ($redemption, $validated): array {
            /** @var PointRedemption $lockedRedemption */
            $lockedRedemption = PointRedemption::query()
                ->whereKey($redemption->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRedemption->status !== PointRedemption::STATUS_PENDING) {
                return ['ok' => false, 'message' => 'Pengajuan penukaran ini sudah diproses sebelumnya.'];
            }

            $lockedRedemption->update([
                'status' => PointRedemption::STATUS_REJECTED,
                'processed_by' => Auth::id(),
                'processed_at' => now(),
                'admin_notes' => $validated['admin_notes'] ?? $lockedRedemption->admin_notes,
            ]);

            /** @var User $peserta */
            $peserta = User::query()
                ->whereKey($lockedRedemption->user_id)
                ->lockForUpdate()
                ->firstOrFail();

            $peserta->increment('points_balance', $lockedRedemption->points_used);

            return [
                'ok' => true,
                'points_refunded' => $lockedRedemption->points_used,
                'peserta_name' => $peserta->name,
            ];
        });

        if (! $result['ok']) {
            return redirect()
                ->route('admin.redemptions.index')
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('admin.redemptions.index')
            ->with(
                'success',
                "Penukaran #{$redemption->id} ditolak. {$result['points_refunded']} poin telah dikembalikan (refund) ke saldo {$result['peserta_name']}."
            );
    }
}
