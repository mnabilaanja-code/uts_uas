<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WasteSubmission>
 */
class WasteSubmissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $wasteType = fake()->randomElement(WasteSubmission::TYPES);
        $isBotol = $wasteType === WasteSubmission::TYPE_BOTOL;
        $weightGrams = $isBotol ? null : fake()->numberBetween(100, 5000);

        return [
            'user_id' => User::factory(),
            'waste_type' => $wasteType,
            'quantity' => $isBotol ? fake()->numberBetween(1, 20) : null,
            'weight_grams' => $weightGrams,
            'weight_kg' => $weightGrams !== null ? round($weightGrams / 1000, 2) : null,
            'points_earned' => fake()->numberBetween(10, 200),
            'status' => WasteSubmission::STATUS_PENDING,
            'notes' => fake()->optional()->sentence(),
            'verified_by' => null,
            'verified_at' => null,
        ];
    }
}
