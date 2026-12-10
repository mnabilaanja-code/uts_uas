<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminGradingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_submission_detail_page_for_botol_and_kaleng(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA, 'name' => 'Budi Peserta']);

        $botolSubmission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 12,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $kalengSubmission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 350,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.submissions.show', $botolSubmission))
            ->assertOk()
            ->assertViewIs('admin.submissions.show')
            ->assertSee('Budi Peserta')
            ->assertSee('Jumlah Botol Aktual (pcs)')
            ->assertSee('Grade A')
            ->assertSee('Grade D');

        $this->actingAs($admin)
            ->get(route('admin.submissions.show', $kalengSubmission))
            ->assertOk()
            ->assertSee('Berat Kaleng Aktual (gram)');
    }

    public function test_admin_can_assign_grade_and_adjust_actual_botol_quantity(): void
    {
        $admin = User::factory()->admin()->create();
        $submission = WasteSubmission::factory()->create([
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 15,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.submissions.grade', $submission), [
            'grade' => WasteSubmission::GRADE_A,
            'actual_quantity' => 14,
            'admin_notes' => '1 botol pecah, 14 botol layak grade A.',
        ]);

        $response->assertRedirect(route('admin.submissions.show', $submission));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('waste_submissions', [
            'id' => $submission->id,
            'grade' => WasteSubmission::GRADE_A,
            'quantity' => 15,
            'actual_quantity' => 14,
            'actual_weight_grams' => null,
            'admin_notes' => '1 botol pecah, 14 botol layak grade A.',
        ]);
    }

    public function test_admin_can_assign_grade_and_adjust_actual_kaleng_weight_grams(): void
    {
        $admin = User::factory()->admin()->create();
        $submission = WasteSubmission::factory()->create([
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 500,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.submissions.grade', $submission), [
            'grade' => WasteSubmission::GRADE_B,
            'actual_weight_grams' => 480,
            'admin_notes' => 'Berat bersih setelah dikeringkan 480 gram.',
        ]);

        $response->assertRedirect(route('admin.submissions.show', $submission));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('waste_submissions', [
            'id' => $submission->id,
            'grade' => WasteSubmission::GRADE_B,
            'weight_grams' => 500,
            'actual_quantity' => null,
            'actual_weight_grams' => 480,
            'admin_notes' => 'Berat bersih setelah dikeringkan 480 gram.',
        ]);
    }

    public function test_grading_validates_grade_options_and_actual_measurements(): void
    {
        $admin = User::factory()->admin()->create();
        $botol = WasteSubmission::factory()->create([
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'weight_grams' => null,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.submissions.show', $botol))
            ->patch(route('admin.submissions.grade', $botol), [
                'grade' => 'E',
                'actual_quantity' => 0,
            ])
            ->assertRedirect(route('admin.submissions.show', $botol))
            ->assertSessionHasErrors(['grade', 'actual_quantity']);
    }

    public function test_admin_cannot_regrade_non_pending_submission(): void
    {
        $admin = User::factory()->admin()->create();
        $approved = WasteSubmission::factory()->create([
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'grade' => WasteSubmission::GRADE_A,
            'actual_quantity' => 10,
            'status' => WasteSubmission::STATUS_APPROVED,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.submissions.grade', $approved), [
                'grade' => WasteSubmission::GRADE_D,
                'actual_quantity' => 5,
            ])
            ->assertRedirect(route('admin.submissions.show', $approved))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('waste_submissions', [
            'id' => $approved->id,
            'grade' => WasteSubmission::GRADE_A,
            'actual_quantity' => 10,
        ]);
    }

    public function test_non_admin_cannot_access_detail_or_grade_routes(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 5,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->get(route('admin.submissions.show', $submission))
            ->assertRedirect(route('login'));

        $this->actingAs($peserta)
            ->get(route('admin.submissions.show', $submission))
            ->assertForbidden();

        $this->actingAs($peserta)
            ->patch(route('admin.submissions.grade', $submission), [
                'grade' => WasteSubmission::GRADE_A,
                'actual_quantity' => 5,
            ])
            ->assertForbidden();
    }
}
