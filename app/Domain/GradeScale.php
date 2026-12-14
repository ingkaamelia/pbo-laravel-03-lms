<?php

namespace App\Domain;

/**
 * Materi 10 - Static & Final.
 * Helper statis konversi persentase -> huruf mutu. Tidak boleh diinstansiasi/di-extend.
 */
final class GradeScale
{
    public const PASSING_PERCENTAGE = 60.0;

    private function __construct()
    {
    }

    public static function letter(float $percentage): string
    {
        return match (true) {
            $percentage >= 85 => 'A',
            $percentage >= 70 => 'B',
            $percentage >= 60 => 'C',
            $percentage >= 50 => 'D',
            default => 'E',
        };
    }

    public static function isPassing(float $percentage, float $threshold = self::PASSING_PERCENTAGE): bool
    {
        return $percentage >= $threshold;
    }
}
