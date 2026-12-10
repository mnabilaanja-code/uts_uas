<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Http\Requests\Peserta\StorePointRedemptionRequest;
use App\Models\PointRedemption;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PointRedemptionController extends Controller
{
    /**
     * Display the point redemption form and logged-in peserta's redemption history.
     */
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user()->fresh();

        $redemptions = $user->pointRedemptions()
            ->with('processor')
            ->latest()
            ->paginate(10);

        $acceptedQuery = $user->pointRedemptions()
            ->whereIn('status', [
                PointRedemption::STATUS_COMPLETED,
                PointRedemption::STATUS_APPROVED,
            ]);

        $redemptionSummary = [
            'accepted_count' => (clone $acceptedQuery)->count(),
            'accepted_points' => (int) (clone $acceptedQuery)->sum('points_used'),
            'accepted_rupiah' => (int) (clone $acceptedQuery)->sum('rupiah_amount'),
            'pending_count' => $user->pointRedemptions()
                ->where('status', PointRedemption::STATUS_PENDING)
                ->count(),
        ];

        return view('peserta.redemptions.index', [
            'user' => $user,
            'redemptions' => $redemptions,
            'redemptionSummary' => $redemptionSummary,
        ]);
    }

    /**
     * Store a new point redemption request and deduct peserta's balance immediately.
     */
    public function store(StorePointRedemptionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $pointsUsed = (int) $validated['points_used'];
        $rupiahAmount = PointRedemption::convertPointsToRupiah($pointsUsed);
        $rewardName = filled($validated['reward_name'] ?? null)
            ? trim((string) $validated['reward_name'])
            : 'Penukaran Poin ke Rupiah';

        $deducted = DB::transaction(function () use ($pointsUsed, $rupiahAmount, $rewardName, $validated): bool {
            /** @var User $peserta */
            $peserta = User::query()
                ->whereKey(Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($peserta->points_balance < $pointsUsed) {
                return false;
            }

            $peserta->decrement('points_balance', $pointsUsed);

            $peserta->pointRedemptions()->create([
                'reward_name' => $rewardName,
                'points_used' => $pointsUsed,
                'rupiah_amount' => $rupiahAmount,
                'status' => PointRedemption::STATUS_PENDING,
                'notes' => $validated['notes'] ?? null,
            ]);

            return true;
        });

        if (! $deducted) {
            return redirect()
                ->route('peserta.redemptions.index')
                ->withInput()
                ->withErrors([
                    'points_used' => 'Saldo poin Anda tidak mencukupi untuk penukaran ini.',
                ])
                ->with('error', 'Saldo poin Anda tidak mencukupi.');
        }

        return redirect()
            ->route('peserta.redemptions.index')
            ->with(
                'success',
                "Pengajuan penukaran {$pointsUsed} poin (Rp ".number_format($rupiahAmount, 0, ',', '.').') berhasil dikirim dan saldo poin Anda langsung terpotong.'
            );
    }
}
