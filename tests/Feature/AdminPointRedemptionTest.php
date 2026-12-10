<?php

namespace Tests\Feature;

use App\Models\PointRedemption;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class AdminPointRedemptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_filter_point_redemptions_page(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA, 'name' => 'Citra Peserta']);

        PointRedemption::factory()->create([
            'user_id' => $peserta->id,
            'points_used' => 20,
            'rupiah_amount' => 2000,
            'status' => PointRedemption::STATUS_PENDING,
            'notes' => 'Pending cairkan ke Dana',
        ]);

        PointRedemption::factory()->create([
            'user_id' => $peserta->id,
            'points_used' => 30,
            'rupiah_amount' => 3000,
            'status' => PointRedemption::STATUS_COMPLETED,
            'notes' => 'Sudah cair transfer bank',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.redemptions.index'))
            ->assertOk()
            ->assertViewIs('admin.redemptions.index')
            ->assertSee('Kelola Penukaran Poin')
            ->assertSee('Citra Peserta')
            ->assertSee('Pending cairkan ke Dana')
            ->assertSee('Sudah cair transfer bank');

        $this->actingAs($admin)
            ->get(route('admin.redemptions.index', ['status' => PointRedemption::STATUS_PENDING]))
            ->assertOk()
            ->assertSee('Pending cairkan ke Dana')
            ->assertDontSee('Sudah cair transfer bank');
    }

    public function test_admin_can_complete_pending_redemption_without_modifying_balance(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 70, // already deducted 30 when submitted
        ]);

        $redemption = PointRedemption::factory()->create([
            'user_id' => $peserta->id,
            'points_used' => 30,
            'rupiah_amount' => 3000,
            'status' => PointRedemption::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.redemptions.complete', $redemption))
            ->assertRedirect(route('admin.redemptions.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('point_redemptions', [
            'id' => $redemption->id,
            'status' => PointRedemption::STATUS_COMPLETED,
            'processed_by' => $admin->id,
        ]);

        $this->assertNotNull($redemption->fresh()->processed_at);
        $this->assertSame(70, $peserta->fresh()->points_balance);
    }

    public function test_admin_rejecting_redemption_automatically_refunds_points_to_peserta(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 100,
        ]);

        // Peserta submits redemption for 40 points -> balance drops to 60
        $this->actingAs($peserta)
            ->post(route('peserta.redemptions.store'), [
                'reward_name' => 'Transfer Bank',
                'points_used' => 40,
                'notes' => 'BCA 123456',
            ])
            ->assertRedirect(route('peserta.redemptions.index'));

        $this->assertSame(60, $peserta->fresh()->points_balance);
        $redemption = PointRedemption::firstOrFail();

        // Admin rejects -> status becomes rejected, 40 points refunded -> balance returns to 100
        $this->actingAs($admin)
            ->patch(route('admin.redemptions.reject', $redemption), [
                'admin_notes' => 'Nomor rekening tidak valid.',
            ])
            ->assertRedirect(route('admin.redemptions.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('point_redemptions', [
            'id' => $redemption->id,
            'status' => PointRedemption::STATUS_REJECTED,
            'processed_by' => $admin->id,
            'admin_notes' => 'Nomor rekening tidak valid.',
        ]);

        $this->assertSame(100, $peserta->fresh()->points_balance);
    }

    public function test_already_processed_redemption_cannot_be_reprocessed_or_double_refunded(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 100,
        ]);

        $rejectedRedemption = PointRedemption::factory()->create([
            'user_id' => $peserta->id,
            'points_used' => 40,
            'status' => PointRedemption::STATUS_REJECTED,
        ]);

        $completedRedemption = PointRedemption::factory()->create([
            'user_id' => $peserta->id,
            'points_used' => 20,
            'status' => PointRedemption::STATUS_COMPLETED,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.redemptions.reject', $rejectedRedemption))
            ->assertRedirect(route('admin.redemptions.index'))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->patch(route('admin.redemptions.reject', $completedRedemption))
            ->assertRedirect(route('admin.redemptions.index'))
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->patch(route('admin.redemptions.complete', $rejectedRedemption))
            ->assertRedirect(route('admin.redemptions.index'))
            ->assertSessionHas('error');

        $this->assertSame(100, $peserta->fresh()->points_balance);
    }

    public function test_reject_rolls_back_redemption_status_if_refund_fails(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 60,
        ]);

        $redemption = PointRedemption::factory()->create([
            'user_id' => $peserta->id,
            'points_used' => 40,
            'status' => PointRedemption::STATUS_PENDING,
        ]);

        DB::listen(function ($query) {
            if (str_contains($query->sql, 'points_balance')) {
                throw new RuntimeException('Simulated refund DB failure.');
            }
        });

        try {
            $this->withoutExceptionHandling()
                ->actingAs($admin)
                ->patch(route('admin.redemptions.reject', $redemption));
            $this->fail('Expected RuntimeException was not thrown.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulated refund DB failure.', $exception->getMessage());
        }

        $this->assertDatabaseHas('point_redemptions', [
            'id' => $redemption->id,
            'status' => PointRedemption::STATUS_PENDING,
            'processed_by' => null,
        ]);

        $this->assertSame(60, $peserta->fresh()->points_balance);
    }

    public function test_non_admin_cannot_access_admin_redemption_routes(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $redemption = PointRedemption::factory()->create(['user_id' => $peserta->id]);

        $this->get(route('admin.redemptions.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($peserta)
            ->get(route('admin.redemptions.index'))
            ->assertForbidden();

        $this->actingAs($peserta)
            ->patch(route('admin.redemptions.complete', $redemption))
            ->assertForbidden();

        $this->actingAs($peserta)
            ->patch(route('admin.redemptions.reject', $redemption))
            ->assertForbidden();
    }
}
