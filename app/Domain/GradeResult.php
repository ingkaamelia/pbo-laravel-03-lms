<?php

namespace App\Domain;

/**
 * Materi 1-5: class hasil penilaian (immutable lewat getter saja).
 */
class GradeResult
{
    public function __construct(
        private Score $score,
        private string $letter,
        private bool $passed,
        private string $note = '',
        private float $penaltyApplied = 0.0,
    ) {
    }

    public function getScore(): Score
    {
        return $this->score;
    }

    public function getLetter(): string
    {
        return $this->letter;
    }

    public function isPassed(): bool
    {
        return $this->passed;
    }

    public function getNote(): string
    {
        return $this->note;
    }

    public function getPenaltyApplied(): float
    {
        return $this->penaltyApplied;
    }
}
