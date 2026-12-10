<?php

namespace Tests\Feature;

use App\Models\PointRedemption;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PesertaPointRedemptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_can_view_point_redemption_page_with_rupiah_calculator(): void
    {
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 120,
        ]);

        $this->actingAs($peserta)
            ->get(route('peserta.redemptions.index'))
            ->assertOk()
            ->assertViewIs('peserta.redemptions.index')
            ->assertSee('Tukar Poin Saya')
            ->assertSee('120 poin')
            ->assertSee('Rp 12.000')
            ->assertSee('10 poin = Rp 1.000')
            ->assertSee('rupiah-preview');
    }

    public function test_peserta_can_redeem_points_and_balance_is_deducted_immediately(): void
    {
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 100,
        ]);

        $response = $this->actingAs($peserta)->post(route('peserta.redemptions.store'), [
            'reward_name' => 'Saldo E-Wallet (Dana/OVO/GoPay)',
            'points_used' => 30,
            'notes' => 'Dana 081234567890',
        ]);

        $response->assertRedirect(route('peserta.redemptions.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('point_redemptions', [
            'user_id' => $peserta->id,
            'reward_name' => 'Saldo E-Wallet (Dana/OVO/GoPay)',
            'points_used' => 30,
            'rupiah_amount' => 3000,
            'status' => PointRedemption::STATUS_PENDING,
            'notes' => 'Dana 081234567890',
        ]);

        $this->assertSame(70, $peserta->fresh()->points_balance);
    }

    public function test_redemption_requires_minimum_10_points_and_multiple_of_10(): void
    {
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 100,
        ]);

        $this->actingAs($peserta)
            ->from(route('peserta.redemptions.index'))
            ->post(route('peserta.redemptions.store'), ['points_used' => 5])
            ->assertRedirect(route('peserta.redemptions.index'))
            ->assertSessionHasErrors('points_used');

        $this->actingAs($peserta)
            ->from(route('peserta.redemptions.index'))
            ->post(route('peserta.redemptions.store'), ['points_used' => 25])
            ->assertRedirect(route('peserta.redemptions.index'))
            ->assertSessionHasErrors('points_used');

        $this->assertSame(100, $peserta->fresh()->points_balance);
        $this->assertDatabaseCount('point_redemptions', 0);
    }

    public function test_redemption_fails_when_points_exceed_peserta_balance(): void
    {
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 30,
        ]);

        $this->actingAs($peserta)
            ->from(route('peserta.redemptions.index'))
            ->post(route('peserta.redemptions.store'), ['points_used' => 50])
            ->assertRedirect(route('peserta.redemptions.index'))
            ->assertSessionHasErrors('points_used')
            ->assertSessionHas('error');

        $this->assertSame(30, $peserta->fresh()->points_balance);
        $this->assertDatabaseCount('point_redemptions', 0);
    }

    public function test_redemption_history_only_shows_logged_in_peserta_records(): void
    {
        $pesertaA = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $pesertaB = User::factory()->create(['role' => User::ROLE_PESERTA]);

        PointRedemption::factory()->create([
            'user_id' => $pesertaA->id,
            'notes' => 'Penukaran unik Peserta A',
        ]);

        PointRedemption::factory()->create([
            'user_id' => $pesertaB->id,
            'notes' => 'Penukaran rahasia Peserta B',
        ]);

        $this->actingAs($pesertaA)
            ->get(route('peserta.redemptions.index'))
            ->assertOk()
            ->assertSee('Penukaran unik Peserta A')
            ->assertDontSee('Penukaran rahasia Peserta B');
    }

    public function test_peserta_redemption_page_displays_total_admin_accepted_redemptions(): void
    {
        $pesertaA = User::factory()->create(['role' => User::ROLE_PESERTA, 'points_balance' => 100]);
        $pesertaB = User::factory()->create(['role' => User::ROLE_PESERTA, 'points_balance' => 100]);

        // Completed / approved for Peserta A (20 + 30 = 50 poin => Rp 5.000)
        PointRedemption::factory()->create([
            'user_id' => $pesertaA->id,
            'points_used' => 20,
            'rupiah_amount' => 2000,
            'status' => PointRedemption::STATUS_COMPLETED,
        ]);

        PointRedemption::factory()->create([
            'user_id' => $pesertaA->id,
            'points_used' => 30,
            'rupiah_amount' => 3000,
            'status' => PointRedemption::STATUS_APPROVED,
        ]);

        // Pending & Rejected for Peserta A must NOT be included
        PointRedemption::factory()->create([
            'user_id' => $pesertaA->id,
            'points_used' => 40,
            'rupiah_amount' => 4000,
            'status' => PointRedemption::STATUS_PENDING,
        ]);

        PointRedemption::factory()->create([
            'user_id' => $pesertaA->id,
            'points_used' => 50,
            'rupiah_amount' => 5000,
            'status' => PointRedemption::STATUS_REJECTED,
        ]);

        // Completed for Peserta B must NOT be included
        PointRedemption::factory()->create([
            'user_id' => $pesertaB->id,
            'points_used' => 90,
            'rupiah_amount' => 9000,
            'status' => PointRedemption::STATUS_COMPLETED,
        ]);

        $response = $this->actingAs($pesertaA)->get(route('peserta.redemptions.index'));

        $response->assertOk();
        $response->assertViewHas('redemptionSummary', function (array $summary): bool {
            return $summary['accepted_count'] === 2
                && $summary['accepted_points'] === 50
                && $summary['accepted_rupiah'] === 5000
                && $summary['pending_count'] === 1;
        });

        $response->assertSee('Total Hasil Penukaran (Di-ACC Admin)')
            ->assertSee('Rp 5.000')
            ->assertSee('50 poin');
    }

    public function test_non_peserta_cannot_access_redemption_routes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->get(route('peserta.redemptions.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($admin)
            ->get(route('peserta.redemptions.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('peserta.redemptions.store'), ['points_used' => 10])
            ->assertForbidden();
    }
}
