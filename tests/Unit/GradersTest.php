<?php

namespace Tests\Unit;

use App\Exceptions\InvalidScoreException;
use App\Interfaces\GradingInterface;
use App\Services\Grading\ManualGrader;
use App\Services\Grading\QuizAutoGrader;
use PHPUnit\Framework\TestCase;

class GradersTest extends TestCase
{
    public function test_both_graders_implement_the_interface(): void
    {
        $this->assertInstanceOf(GradingInterface::class, new ManualGrader());
        $this->assertInstanceOf(GradingInterface::class, new QuizAutoGrader());
    }

    public function test_manual_grader_applies_late_penalty(): void
    {
        $result = (new ManualGrader())->grade(80, 100, ['late' => true, 'penalty_percent' => 10]);

        $this->assertSame(72.0, $result->getScore()->getValue());
        $this->assertSame(8.0, $result->getPenaltyApplied());
        $this->assertSame('B', $result->getLetter());
    }

    public function test_manual_grader_no_penalty_when_on_time(): void
    {
        $result = (new ManualGrader())->grade(80, 100, ['late' => false, 'penalty_percent' => 10]);
        $this->assertSame(80.0, $result->getScore()->getValue());
    }

    public function test_manual_grader_rejects_invalid_score(): void
    {
        $this->expectException(InvalidScoreException::class);
        (new ManualGrader())->grade(150, 100);
    }

    public function test_quiz_grader_pass_and_fail(): void
    {
        $grader = new QuizAutoGrader();
        $this->assertTrue($grader->grade(8, 10, ['passing' => 70])->isPassed());
        $this->assertFalse($grader->grade(6, 10, ['passing' => 70])->isPassed());
    }
}
