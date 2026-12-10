<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PointRedemption;
use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with summary stats, charts, and filterable submission history.
     */
    public function index(Request $request): View
    {
        $selectedStatus = $request->query('status');
        if (! in_array($selectedStatus, WasteSubmission::STATUSES, true)) {
            $selectedStatus = null;
        }

        $totalPeserta = User::where('role', User::ROLE_PESERTA)->count();
        $botolCount = WasteSubmission::where('waste_type', WasteSubmission::TYPE_BOTOL)->count();
        $kalengCount = WasteSubmission::where('waste_type', WasteSubmission::TYPE_KALENG)->count();

        $totalBotolPcs = (int) WasteSubmission::query()
            ->where('waste_type', WasteSubmission::TYPE_BOTOL)
            ->where('status', WasteSubmission::STATUS_APPROVED)
            ->selectRaw('COALESCE(SUM(COALESCE(actual_quantity, quantity, 0)), 0) as total')
            ->value('total');

        $totalKalengGrams = (int) WasteSubmission::query()
            ->where('waste_type', WasteSubmission::TYPE_KALENG)
            ->where('status', WasteSubmission::STATUS_APPROVED)
            ->selectRaw('COALESCE(SUM(COALESCE(actual_weight_grams, weight_grams, 0)), 0) as total')
            ->value('total');

        $pendingCount = WasteSubmission::where('status', WasteSubmission::STATUS_PENDING)->count();
        $approvedCount = WasteSubmission::where('status', WasteSubmission::STATUS_APPROVED)->count();
        $rejectedCount = WasteSubmission::where('status', WasteSubmission::STATUS_REJECTED)->count();

        $totalRedemptions = PointRedemption::count();
        $pendingRedemptionsCount = PointRedemption::where('status', PointRedemption::STATUS_PENDING)->count();

        $recentSubmissions = WasteSubmission::with(['user', 'verifier'])
            ->forStatus($selectedStatus)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.admin', [
            'stats' => [
                'total_peserta' => $totalPeserta,
                'total_submissions' => $botolCount + $kalengCount,
                'botol_count' => $botolCount,
                'kaleng_count' => $kalengCount,
                'total_botol_pcs' => $totalBotolPcs,
                'total_kaleng_grams' => $totalKalengGrams,
                'pending_count' => $pendingCount,
                'approved_count' => $approvedCount,
                'rejected_count' => $rejectedCount,
                'total_redemptions' => $totalRedemptions,
                'pending_redemptions_count' => $pendingRedemptionsCount,
                'total_pending_requests' => $pendingCount + $pendingRedemptionsCount,
            ],
            'recentSubmissions' => $recentSubmissions,
            'selectedStatus' => $selectedStatus,
        ]);
    }
}
