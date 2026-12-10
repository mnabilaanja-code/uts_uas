<?php

namespace Database\Factories;

use App\Models\PointRedemption;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PointRedemption>
 */
class PointRedemptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $points = fake()->numberBetween(1, 30) * PointRedemption::POINT_MULTIPLE;

        return [
            'user_id' => User::factory(),
            'reward_name' => fake()->randomElement(['Saldo E-Wallet', 'Transfer Bank', 'Tunai Bank Sampah']),
            'points_used' => $points,
            'rupiah_amount' => PointRedemption::convertPointsToRupiah($points),
            'status' => PointRedemption::STATUS_PENDING,
            'notes' => fake()->optional()->sentence(),
            'processed_by' => null,
            'processed_at' => null,
        ];
    }
}
