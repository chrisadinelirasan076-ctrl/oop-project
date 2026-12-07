<?php

namespace Tests\Unit;

use App\Domain\Priority\PriorityEvaluator;
use Carbon\Carbon;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PriorityEvaluatorTest extends TestCase
{
    public function test_standard_priorities_assign_correct_sla_hours(): void
    {
        $low = new PriorityEvaluator('low', isSafetyHazard: false);
        $this->assertEquals('low', $low->getPriority());
        $this->assertEquals(72, $low->getSlaHours());

        $medium = new PriorityEvaluator('medium', isSafetyHazard: false);
        $this->assertEquals('medium', $medium->getPriority());
        $this->assertEquals(48, $medium->getSlaHours());

        $high = new PriorityEvaluator('high', isSafetyHazard: false);
        $this->assertEquals('high', $high->getPriority());
        $this->assertEquals(24, $high->getSlaHours());

        $critical = new PriorityEvaluator('critical', isSafetyHazard: false);
        $this->assertEquals('critical', $critical->getPriority());
        $this->assertEquals(4, $critical->getSlaHours());
    }

    public function test_safety_hazard_automatically_escalates_to_critical_and_sets_4h_sla(): void
    {
        // Even if reported as 'low', safety hazard must force critical
        $evaluator = new PriorityEvaluator('low', isSafetyHazard: true);

        $this->assertTrue($evaluator->isSafetyHazard());
        $this->assertEquals('critical', $evaluator->getPriority());
        $this->assertEquals(4, $evaluator->getSlaHours());
    }

    public function test_rejects_invalid_priority_strings(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new PriorityEvaluator('super_urgent');
    }

    public function test_calculates_expected_completion_date_correctly(): void
    {
        $start = Carbon::parse('2026-10-01 10:00:00');
        $evaluator = new PriorityEvaluator('high', isSafetyHazard: false); // 24 hours SLA

        $expected = $evaluator->calculateExpectedCompletionDate($start);

        $this->assertEquals('2026-10-02 10:00:00', $expected->toDateTimeString());
    }
}
