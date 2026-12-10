<?php

namespace Tests\Feature;

use App\Models\PointRedemption;
use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EloquentRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_required_tables_and_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('users', ['id', 'name', 'email', 'role', 'password']));
        $this->assertTrue(Schema::hasColumns('waste_submissions', [
            'id',
            'user_id',
            'waste_type',
            'quantity',
            'weight_kg',
            'points_earned',
            'status',
            'notes',
            'verified_by',
            'verified_at',
        ]));
        $this->assertTrue(Schema::hasColumns('point_redemptions', [
            'id',
            'user_id',
            'reward_name',
            'points_used',
            'status',
            'notes',
            'processed_by',
            'processed_at',
        ]));
    }

    public function test_user_has_many_waste_submissions_and_waste_submission_belongs_to_user_and_verifier(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $admin = User::factory()->admin()->create();

        $submission = WasteSubmission::factory()->create([
            'user_id' => $peserta->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'points_earned' => 100,
            'status' => WasteSubmission::STATUS_APPROVED,
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        $this->assertCount(1, $peserta->wasteSubmissions);
        $this->assertTrue($peserta->wasteSubmissions->first()->is($submission));
        $this->assertTrue($submission->user->is($peserta));

        $this->assertCount(1, $admin->verifiedWasteSubmissions);
        $this->assertTrue($submission->verifier->is($admin));
    }

    public function test_user_has_many_point_redemptions_and_point_redemption_belongs_to_user_and_processor(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $admin = User::factory()->admin()->create();

        $redemption = PointRedemption::factory()->create([
            'user_id' => $peserta->id,
            'reward_name' => 'Voucher Belanja Rp25.000',
            'points_used' => 250,
            'status' => PointRedemption::STATUS_APPROVED,
            'processed_by' => $admin->id,
            'processed_at' => now(),
        ]);

        $this->assertCount(1, $peserta->pointRedemptions);
        $this->assertTrue($peserta->pointRedemptions->first()->is($redemption));
        $this->assertTrue($redemption->user->is($peserta));

        $this->assertCount(1, $admin->processedPointRedemptions);
        $this->assertTrue($redemption->processor->is($admin));
    }
}
