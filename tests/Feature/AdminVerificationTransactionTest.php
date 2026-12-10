<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class AdminVerificationTransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_approving_graded_botol_calculates_points_and_adds_to_peserta_balance(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 50,
        ]);

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 15,
            'actual_quantity' => 12,
            'weight_grams' => null,
            'grade' => WasteSubmission::GRADE_A,
            'points_earned' => 0,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.submissions.approve', $submission));

        $response->assertRedirect(route('admin.submissions.pending'));
        $response->assertSessionHas('success');

        // 12 botol * 10 poin/pcs * 1.0 (Grade A) = 120 poin; 50 + 120 = 170
        $this->assertDatabaseHas('waste_submissions', [
            'id' => $submission->id,
            'status' => WasteSubmission::STATUS_APPROVED,
            'points_earned' => 120,
            'verified_by' => $admin->id,
        ]);

        $this->assertSame(170, $peserta->fresh()->points_balance);
    }

    public function test_approving_graded_kaleng_calculates_points_per_500_gram_and_credits_balance(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 0,
        ]);

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'quantity' => null,
            'weight_grams' => 1200,
            'actual_weight_grams' => 1000,
            'grade' => WasteSubmission::GRADE_B,
            'points_earned' => 0,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.submissions.approve', $submission))
            ->assertRedirect(route('admin.submissions.pending'))
            ->assertSessionHas('success');

        // (1000 / 500) * 50 poin * 0.8 (Grade B) = 80 poin
        $this->assertDatabaseHas('waste_submissions', [
            'id' => $submission->id,
            'status' => WasteSubmission::STATUS_APPROVED,
            'points_earned' => 80,
            'verified_by' => $admin->id,
        ]);

        $this->assertSame(80, $peserta->fresh()->points_balance);
    }

    public function test_cannot_approve_submission_without_grade(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 10,
        ]);

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 5,
            'grade' => null,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.submissions.approve', $submission))
            ->assertRedirect(route('admin.submissions.show', $submission))
            ->assertSessionHas('error');

        $this->assertSame(WasteSubmission::STATUS_PENDING, $submission->fresh()->status);
        $this->assertSame(10, $peserta->fresh()->points_balance);
    }

    public function test_reapproving_already_approved_submission_does_not_double_credit_balance(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 100,
        ]);

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'actual_quantity' => 10,
            'grade' => WasteSubmission::GRADE_A,
            'points_earned' => 100,
            'status' => WasteSubmission::STATUS_APPROVED,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.submissions.approve', $submission))
            ->assertRedirect(route('admin.submissions.show', $submission))
            ->assertSessionHas('error');

        $this->assertSame(100, $peserta->fresh()->points_balance);
    }

    public function test_rejecting_pending_submission_sets_rejected_status_and_zero_points(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 25,
        ]);

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'weight_grams' => 500,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.submissions.reject', $submission), [
                'admin_notes' => 'Kaleng tercampur limbah non-logam.',
            ])
            ->assertRedirect(route('admin.submissions.pending'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('waste_submissions', [
            'id' => $submission->id,
            'status' => WasteSubmission::STATUS_REJECTED,
            'points_earned' => 0,
            'verified_by' => $admin->id,
            'admin_notes' => 'Kaleng tercampur limbah non-logam.',
        ]);

        $this->assertSame(25, $peserta->fresh()->points_balance);
    }

    public function test_rejecting_graded_submission_resets_points_to_zero_and_keeps_balance_unchanged(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 60,
        ]);

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'actual_quantity' => 10,
            'grade' => WasteSubmission::GRADE_A,
            'points_earned' => 100,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.submissions.reject', $submission), [
                'admin_notes' => 'Tidak memenuhi standar kebersihan.',
            ])
            ->assertRedirect(route('admin.submissions.pending'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('waste_submissions', [
            'id' => $submission->id,
            'status' => WasteSubmission::STATUS_REJECTED,
            'points_earned' => 0,
            'verified_by' => $admin->id,
        ]);

        $this->assertSame(60, $peserta->fresh()->points_balance);
    }

    public function test_cannot_reject_already_approved_submission(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 100,
        ]);

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'actual_quantity' => 10,
            'grade' => WasteSubmission::GRADE_A,
            'points_earned' => 100,
            'status' => WasteSubmission::STATUS_APPROVED,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.submissions.reject', $submission))
            ->assertRedirect(route('admin.submissions.show', $submission))
            ->assertSessionHas('error');

        $this->assertSame(WasteSubmission::STATUS_APPROVED, $submission->fresh()->status);
        $this->assertSame(100, $submission->fresh()->points_earned);
        $this->assertSame(100, $peserta->fresh()->points_balance);
    }

    public function test_approve_rolls_back_submission_changes_if_transaction_fails(): void
    {
        $admin = User::factory()->admin()->create();
        $peserta = User::factory()->create([
            'role' => User::ROLE_PESERTA,
            'points_balance' => 0,
        ]);

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'actual_quantity' => 10,
            'grade' => WasteSubmission::GRADE_A,
            'points_earned' => 0,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        DB::listen(function ($query) {
            if (str_contains($query->sql, 'points_balance')) {
                throw new RuntimeException('Simulated failure while crediting points_balance.');
            }
        });

        try {
            $this->withoutExceptionHandling()
                ->actingAs($admin)
                ->patch(route('admin.submissions.approve', $submission));
            $this->fail('Expected RuntimeException was not thrown.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulated failure while crediting points_balance.', $exception->getMessage());
        }

        $this->assertDatabaseHas('waste_submissions', [
            'id' => $submission->id,
            'status' => WasteSubmission::STATUS_PENDING,
            'points_earned' => 0,
            'verified_by' => null,
        ]);

        $this->assertSame(0, $peserta->fresh()->points_balance);
    }

    public function test_non_admin_cannot_approve_or_reject_submissions(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'grade' => WasteSubmission::GRADE_A,
            'status' => WasteSubmission::STATUS_PENDING,
        ]);

        $this->actingAs($peserta)
            ->patch(route('admin.submissions.approve', $submission))
            ->assertForbidden();

        $this->actingAs($peserta)
            ->patch(route('admin.submissions.reject', $submission))
            ->assertForbidden();
    }
}
