<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PesertaWasteSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_peserta_dashboard_renders_dynamic_waste_submission_form(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);

        $response = $this->actingAs($peserta)->get(route('peserta.dashboard'));

        $response->assertOk();
        $response->assertSee('Input Setoran Limbah');
        $response->assertSee('Jumlah (pcs)');
        $response->assertSee('Estimasi Berat (gram)');
        $response->assertSee('botol-input-group');
        $response->assertSee('kaleng-input-group');
    }

    public function test_peserta_can_submit_botol_with_quantity_pcs(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);

        $response = $this->actingAs($peserta)->post(route('peserta.submissions.store'), [
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 15,
            'weight_grams' => 999,
            'notes' => 'Botol air mineral 600ml',
        ]);

        $response->assertRedirect(route('peserta.submissions.index'));
        $this->assertDatabaseHas('waste_submissions', [
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 15,
            'weight_grams' => null,
            'weight_kg' => null,
            'points_earned' => 0,
            'status' => WasteSubmission::STATUS_PENDING,
            'notes' => 'Botol air mineral 600ml',
        ]);
    }

    public function test_peserta_can_submit_kaleng_with_weight_grams(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);

        $response = $this->actingAs($peserta)->post(route('peserta.submissions.store'), [
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => 99,
            'weight_grams' => 450,
            'notes' => 'Kaleng minuman aluminium',
        ]);

        $response->assertRedirect(route('peserta.submissions.index'));
        $this->assertDatabaseHas('waste_submissions', [
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 450,
            'weight_kg' => 0.45,
            'points_earned' => 0,
            'status' => WasteSubmission::STATUS_PENDING,
            'notes' => 'Kaleng minuman aluminium',
        ]);
    }

    public function test_new_submission_always_has_pending_status_and_zero_points_even_if_tampered(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);

        $this->actingAs($peserta)->post(route('peserta.submissions.store'), [
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'status' => WasteSubmission::STATUS_APPROVED,
            'points_earned' => 5000,
        ])->assertRedirect(route('peserta.submissions.index'));

        $this->assertDatabaseHas('waste_submissions', [
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'status' => WasteSubmission::STATUS_PENDING,
            'points_earned' => 0,
        ]);
    }

    public function test_submission_requires_quantity_for_botol_and_weight_grams_for_kaleng(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);

        $this->actingAs($peserta)
            ->from(route('peserta.dashboard'))
            ->post(route('peserta.submissions.store'), [
                'waste_type' => WasteSubmission::TYPE_BOTOL,
            ])
            ->assertRedirect(route('peserta.dashboard'))
            ->assertSessionHasErrors('quantity');

        $this->actingAs($peserta)
            ->from(route('peserta.dashboard'))
            ->post(route('peserta.submissions.store'), [
                'waste_type' => WasteSubmission::TYPE_KALENG,
            ])
            ->assertRedirect(route('peserta.dashboard'))
            ->assertSessionHasErrors('weight_grams');
    }

    public function test_peserta_history_page_only_displays_logged_in_peserta_submissions(): void
    {
        $pesertaA = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $pesertaB = User::factory()->create(['role' => User::ROLE_PESERTA]);

        WasteSubmission::factory()->create([
            'user_id' => $pesertaA->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 7,
            'weight_grams' => null,
            'notes' => 'Setoran unik milik Peserta A',
        ]);

        WasteSubmission::factory()->create([
            'user_id' => $pesertaB->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 850,
            'notes' => 'Setoran rahasia milik Peserta B',
        ]);

        $this->actingAs($pesertaA)
            ->get(route('peserta.submissions.index'))
            ->assertOk()
            ->assertSee('Riwayat Setoran Saya')
            ->assertSee('Setoran unik milik Peserta A')
            ->assertDontSee('Setoran rahasia milik Peserta B');

        $this->actingAs($pesertaA)
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertSee('Setoran unik milik Peserta A')
            ->assertDontSee('Setoran rahasia milik Peserta B');

        $this->actingAs($pesertaB)
            ->get(route('peserta.submissions.index'))
            ->assertOk()
            ->assertSee('Setoran rahasia milik Peserta B')
            ->assertDontSee('Setoran unik milik Peserta A');
    }

    public function test_non_peserta_cannot_access_submission_routes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->get(route('peserta.submissions.index'))
            ->assertRedirect(route('login'));

        $this->post(route('peserta.submissions.store'), [
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 5,
        ])->assertRedirect(route('login'));

        $this->actingAs($admin)
            ->get(route('peserta.submissions.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('peserta.submissions.store'), [
                'waste_type' => WasteSubmission::TYPE_BOTOL,
                'quantity' => 5,
            ])
            ->assertForbidden();
    }
}
