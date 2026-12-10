<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminHistoryFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_filters_history_table_by_status(): void
    {
        $admin = User::factory()->admin()->create();
        $pesertaPending = User::factory()->create(['role' => User::ROLE_PESERTA, 'name' => 'Peserta Pending Satu']);
        $pesertaApproved = User::factory()->create(['role' => User::ROLE_PESERTA, 'name' => 'Peserta Approved Dua']);
        $pesertaRejected = User::factory()->create(['role' => User::ROLE_PESERTA, 'name' => 'Peserta Rejected Tiga']);

        WasteSubmission::factory()->create([
            'user_id' => $pesertaPending->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 11,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $pesertaApproved->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 777,
            'status' => WasteSubmission::STATUS_APPROVED,
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $pesertaRejected->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 33,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_REJECTED,
        ]);

        // Unfiltered dashboard shows all 3
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Peserta Pending Satu')
            ->assertSee('Peserta Approved Dua')
            ->assertSee('Peserta Rejected Tiga');

        // Filter: pending
        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['status' => WasteSubmission::STATUS_PENDING]))
            ->assertOk()
            ->assertSee('Peserta Pending Satu')
            ->assertDontSee('Peserta Approved Dua')
            ->assertDontSee('Peserta Rejected Tiga');

        // Filter: approved
        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['status' => WasteSubmission::STATUS_APPROVED]))
            ->assertOk()
            ->assertSee('Peserta Approved Dua')
            ->assertDontSee('Peserta Pending Satu')
            ->assertDontSee('Peserta Rejected Tiga');

        // Filter: rejected
        $this->actingAs($admin)
            ->get(route('admin.dashboard', ['status' => WasteSubmission::STATUS_REJECTED]))
            ->assertOk()
            ->assertSee('Peserta Rejected Tiga')
            ->assertDontSee('Peserta Pending Satu')
            ->assertDontSee('Peserta Approved Dua');
    }

    public function test_admin_history_page_filters_by_status_and_waste_type(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);

        WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 14,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_APPROVED,
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 650,
            'status' => WasteSubmission::STATUS_APPROVED,
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 29,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_REJECTED,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.submissions.history', [
                'status' => WasteSubmission::STATUS_APPROVED,
                'waste_type' => WasteSubmission::TYPE_BOTOL,
            ]))
            ->assertOk()
            ->assertViewIs('admin.submissions.history')
            ->assertSee('14 pcs')
            ->assertDontSee('650 gram')
            ->assertDontSee('29 pcs');
    }

    public function test_non_admin_cannot_access_admin_history_page(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);

        $this->get(route('admin.submissions.history'))
            ->assertRedirect(route('login'));

        $this->actingAs($peserta)
            ->get(route('admin.submissions.history'))
            ->assertForbidden();
    }
}
