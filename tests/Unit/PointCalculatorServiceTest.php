<?php

namespace Tests\Unit;

use App\Models\WasteSubmission;
use App\Services\PointCalculatorService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PointCalculatorServiceTest extends TestCase
{
    private PointCalculatorService $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new PointCalculatorService;
    }

    public function test_calculates_botol_points_per_pcs_by_grade(): void
    {
        $this->assertSame(100, $this->calculator->calculateFor(WasteSubmission::TYPE_BOTOL, 10, WasteSubmission::GRADE_A));
        $this->assertSame(80, $this->calculator->calculateFor(WasteSubmission::TYPE_BOTOL, 10, WasteSubmission::GRADE_B));
        $this->assertSame(60, $this->calculator->calculateFor(WasteSubmission::TYPE_BOTOL, 10, WasteSubmission::GRADE_C));
        $this->assertSame(40, $this->calculator->calculateFor(WasteSubmission::TYPE_BOTOL, 10, WasteSubmission::GRADE_D));
    }

    public function test_calculates_kaleng_points_per_500_gram_by_grade(): void
    {
        $this->assertSame(50, $this->calculator->calculateFor(WasteSubmission::TYPE_KALENG, 500, WasteSubmission::GRADE_A));
        $this->assertSame(80, $this->calculator->calculateFor(WasteSubmission::TYPE_KALENG, 1000, WasteSubmission::GRADE_B));
        $this->assertSame(30, $this->calculator->calculateFor(WasteSubmission::TYPE_KALENG, 500, WasteSubmission::GRADE_C));
        $this->assertSame(20, $this->calculator->calculateFor(WasteSubmission::TYPE_KALENG, 500, WasteSubmission::GRADE_D));
        $this->assertSame(25, $this->calculator->calculateFor(WasteSubmission::TYPE_KALENG, 250, WasteSubmission::GRADE_A));
    }

    public function test_calculate_uses_actual_measurements_when_present(): void
    {
        $botol = new WasteSubmission([
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 20,
            'actual_quantity' => 12,
            'grade' => WasteSubmission::GRADE_A,
        ]);

        $kaleng = new WasteSubmission([
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'weight_grams' => 1000,
            'actual_weight_grams' => 500,
            'grade' => WasteSubmission::GRADE_B,
        ]);

        $this->assertSame(120, $this->calculator->calculate($botol));
        $this->assertSame(40, $this->calculator->calculate($kaleng));
    }

    public function test_calculate_throws_when_grade_is_missing_or_invalid(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $submission = new WasteSubmission([
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'quantity' => 10,
            'grade' => null,
        ]);

        $this->calculator->calculate($submission);
    }
}
