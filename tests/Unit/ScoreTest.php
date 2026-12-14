<?php

namespace Tests\Unit;

use App\Domain\GradeScale;
use App\Domain\Score;
use App\Exceptions\InvalidScoreException;
use PHPUnit\Framework\TestCase;

class ScoreTest extends TestCase
{
    public function test_percentage_is_calculated(): void
    {
        $this->assertSame(75.0, (new Score(15, 20))->percentage());
    }

    public function test_score_out_of_range_throws_custom_exception(): void
    {
        $this->expectException(InvalidScoreException::class);
        new Score(120, 100);
    }

    public function test_max_must_be_positive(): void
    {
        $this->expectException(InvalidScoreException::class);
        new Score(0, 0);
    }

    public function test_grade_scale_letters(): void
    {
        $this->assertSame('A', GradeScale::letter(90));
        $this->assertSame('B', GradeScale::letter(75));
        $this->assertSame('C', GradeScale::letter(60));
        $this->assertSame('E', GradeScale::letter(10));
        $this->assertTrue(GradeScale::isPassing(60));
        $this->assertFalse(GradeScale::isPassing(59.9));
    }
}
