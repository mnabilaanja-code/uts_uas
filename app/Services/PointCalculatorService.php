<?php

namespace App\Services;

use App\Models\WasteSubmission;
use InvalidArgumentException;

class PointCalculatorService
{
    public const BOTOL_POINTS_PER_PCS = 10;

    public const KALENG_POINTS_PER_500_GRAM = 50;

    public const KALENG_UNIT_GRAMS = 500;

    /**
     * Grade multipliers applied to base points.
     *
     * @var array<string, float>
     */
    public const GRADE_MULTIPLIERS = [
        WasteSubmission::GRADE_A => 1.0,
        WasteSubmission::GRADE_B => 0.8,
        WasteSubmission::GRADE_C => 0.6,
        WasteSubmission::GRADE_D => 0.4,
    ];

    /**
     * Calculate points for a given waste submission using actual measurements if set.
     */
    public function calculate(WasteSubmission $submission): int
    {
        $grade = $submission->grade;
        if (! is_string($grade) || ! array_key_exists($grade, self::GRADE_MULTIPLIERS)) {
            throw new InvalidArgumentException('Grade setoran harus bernilai A, B, C, atau D.');
        }

        $amount = $submission->waste_type === WasteSubmission::TYPE_BOTOL
            ? (int) ($submission->effectiveQuantity() ?? 0)
            : (int) ($submission->effectiveWeightGrams() ?? 0);

        return $this->calculateFor($submission->waste_type, $amount, $grade);
    }

    /**
     * Calculate points from waste type, amount (pcs or grams), and grade.
     */
    public function calculateFor(string $wasteType, int $amount, string $grade): int
    {
        if ($amount <= 0) {
            return 0;
        }

        $multiplier = $this->gradeMultiplier($grade);

        $basePoints = match ($wasteType) {
            WasteSubmission::TYPE_BOTOL => $amount * self::BOTOL_POINTS_PER_PCS,
            WasteSubmission::TYPE_KALENG => ($amount / self::KALENG_UNIT_GRAMS) * self::KALENG_POINTS_PER_500_GRAM,
            default => throw new InvalidArgumentException("Jenis limbah tidak dikenal: {$wasteType}"),
        };

        return max(0, (int) round($basePoints * $multiplier));
    }

    /**
     * Get the multiplier for the given grade.
     */
    public function gradeMultiplier(string $grade): float
    {
        if (! array_key_exists($grade, self::GRADE_MULTIPLIERS)) {
            throw new InvalidArgumentException("Grade tidak valid: {$grade}");
        }

        return self::GRADE_MULTIPLIERS[$grade];
    }
}
