<?php

namespace App\Services\Grading;

use App\Domain\GradeResult;
use App\Domain\GradeScale;
use App\Domain\Score;
use App\Interfaces\GradingInterface;

/**
 * Materi 9 - implements GradingInterface.
 * Materi 7 - Polymorphism: penilaian TUGAS oleh dosen, dengan penalti keterlambatan.
 *
 * options: ['late' => bool, 'penalty_percent' => float]
 */
class ManualGrader implements GradingInterface
{
    public function label(): string
    {
        return 'Penilaian manual dosen';
    }

    public function grade(float $earned, float $max, array $options = []): GradeResult
    {
        new Score($earned, $max); // validasi rentang nilai awal (bisa melempar InvalidScoreException)

        $late = (bool) ($options['late'] ?? false);
        $penaltyPercent = (float) ($options['penalty_percent'] ?? 0);

        $penalty = $late ? round($earned * $penaltyPercent / 100, 2) : 0.0;
        $final = new Score(round($earned - $penalty, 2), $max);

        $note = $penalty > 0
            ? "Dipotong {$penaltyPercent}% ({$penalty} poin) karena terlambat."
            : 'Tidak ada penalti.';

        return new GradeResult(
            $final,
            GradeScale::letter($final->percentage()),
            GradeScale::isPassing($final->percentage()),
            $note,
            $penalty,
        );
    }
}
