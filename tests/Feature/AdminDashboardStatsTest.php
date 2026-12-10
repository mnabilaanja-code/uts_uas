<?php

namespace Tests\Feature;

use App\Models\PointRedemption;
use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_summary_cards_with_accurate_totals(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta1 = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $peserta2 = User::factory()->create(['role' => User::ROLE_PESERTA]);

        // Approved Botol (actual_quantity overrides initial quantity)
        WasteSubmission::factory()->create([
            'user_id' => $peserta1->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 20,
            'actual_quantity' => 18,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_APPROVED,
        ]);

        // Approved Botol without actual_quantity adjustment (falls back to quantity)
        WasteSubmission::factory()->create([
            'user_id' => $peserta2->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 7,
            'actual_quantity' => null,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_APPROVED,
        ]);

        // Approved Kaleng (actual_weight_grams = 1250g)
        WasteSubmission::factory()->create([
            'user_id' => $peserta1->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 1500,
            'actual_weight_grams' => 1250,
            'status' => WasteSubmission::STATUS_APPROVED,
        ]);

        // Pending & Rejected submissions (must NOT be included in collected totals; pending counts toward pending card)
        WasteSubmission::factory()->create([
            'user_id' => $peserta2->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 100,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $peserta2->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 999,
            'status' => WasteSubmission::STATUS_REJECTED,
        ]);

        // 1 pending redemption + 1 completed redemption
        PointRedemption::factory()->create([
            'user_id' => $peserta1->id,
            'status' => PointRedemption::STATUS_PENDING,
        ]);

        PointRedemption::factory()->create([
            'user_id' => $peserta1->id,
            'status' => PointRedemption::STATUS_COMPLETED,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('stats', function (array $stats): bool {
            return $stats['total_peserta'] === 2
                && $stats['total_botol_pcs'] === 25
                && $stats['total_kaleng_grams'] === 1250
                && $stats['pending_count'] === 1
                && $stats['pending_redemptions_count'] === 1
                && $stats['total_pending_requests'] === 2;
        });

        $response->assertSee('Total Peserta Terdaftar')
            ->assertSee('Total Berat Kaleng Terkumpul')
            ->assertSee('1.250 gram')
            ->assertSee('Total Botol Terkumpul')
            ->assertSee('25 pcs')
            ->assertSee('Pengajuan Masih Pending')
            ->assertSee('1 setoran');
    }
}
