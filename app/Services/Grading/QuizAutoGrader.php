<?php

namespace App\Services\Grading;

use App\Domain\GradeResult;
use App\Domain\GradeScale;
use App\Domain\Score;
use App\Interfaces\GradingInterface;

/**
 * Materi 9 - implements GradingInterface.
 * Materi 7 - Polymorphism: penilaian KUIS otomatis, lulus/tidak berdasarkan passing score.
 *
 * options: ['passing' => float]
 */
class QuizAutoGrader implements GradingInterface
{
    public function label(): string
    {
        return 'Penilaian otomatis kuis';
    }

    public function grade(float $earned, float $max, array $options = []): GradeResult
    {
        $score = new Score($earned, $max);
        $passing = (float) ($options['passing'] ?? GradeScale::PASSING_PERCENTAGE);
        $passed = GradeScale::isPassing($score->percentage(), $passing);

        return new GradeResult(
            $score,
            GradeScale::letter($score->percentage()),
            $passed,
            $passed
                ? 'Selamat, Anda lulus kuis ini.'
                : "Belum lulus (minimal {$passing}). Silakan coba lagi."
        );
    }
}
