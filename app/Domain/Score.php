<?php

namespace App\Domain;

use App\Exceptions\InvalidScoreException;

/**
 * Materi 1-2 (Class & Object), 4 (Constructor), 5 (Encapsulation), 10 (final).
 * Value object nilai: tidak dapat di-extend dan datanya tidak dapat diubah dari luar.
 */
final class Score
{
    public function __construct(
        private float $value,
        private float $max = 100.0,
    ) {
        if ($max <= 0) {
            throw new InvalidScoreException('Nilai maksimum harus lebih dari 0.');
        }
        if ($value < 0 || $value > $max) {
            throw new InvalidScoreException("Nilai {$value} berada di luar rentang 0 - {$max}.");
        }
    }

    public function getValue(): float
    {
        return $this->value;
    }

    public function getMax(): float
    {
        return $this->max;
    }

    public function percentage(): float
    {
        return round($this->value / $this->max * 100, 2);
    }

    public static function fromPercentage(float $percentage): self
    {
        return new self($percentage, 100.0);
    }
}
