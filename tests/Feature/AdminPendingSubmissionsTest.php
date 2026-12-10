<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPendingSubmissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_pending_submissions_page(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);

        $this->get(route('admin.submissions.pending'))
            ->assertRedirect(route('login'));

        $this->actingAs($peserta)
            ->get(route('admin.submissions.pending'))
            ->assertForbidden();
    }

    public function test_admin_pending_page_only_displays_pending_submissions(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA, 'name' => 'Ani Peserta']);

        WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_PENDING,
            'notes' => 'Setoran pending botol unik',
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 300,
            'status' => WasteSubmission::STATUS_APPROVED,
            'notes' => 'Setoran sudah disetujui',
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 5,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_REJECTED,
            'notes' => 'Setoran sudah ditolak',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.submissions.pending'))
            ->assertOk()
            ->assertViewIs('admin.submissions.pending')
            ->assertSee('Daftar Setoran Masuk (Pending)')
            ->assertSee('Ani Peserta')
            ->assertSee('Setoran pending botol unik')
            ->assertDontSee('Setoran sudah disetujui')
            ->assertDontSee('Setoran sudah ditolak');
    }

    public function test_admin_can_filter_pending_submissions_by_waste_type(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);

        WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 8,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_PENDING,
            'notes' => 'Filter pending botol',
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 500,
            'status' => WasteSubmission::STATUS_PENDING,
            'notes' => 'Filter pending kaleng',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.submissions.pending', ['waste_type' => WasteSubmission::TYPE_BOTOL]))
            ->assertOk()
            ->assertSee('Filter pending botol')
            ->assertDontSee('Filter pending kaleng');

        $this->actingAs($admin)
            ->get(route('admin.submissions.pending', ['waste_type' => WasteSubmission::TYPE_KALENG]))
            ->assertOk()
            ->assertSee('Filter pending kaleng')
            ->assertDontSee('Filter pending botol');
    }
}
