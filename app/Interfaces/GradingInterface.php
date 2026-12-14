<?php

namespace App\Interfaces;

use App\Domain\GradeResult;

/**
 * Materi 9 - Interface.
 * Kontrak perilaku untuk semua strategi penilaian di LMS.
 */
interface GradingInterface
{
    /** Nama strategi penilaian (untuk ditampilkan di UI). */
    public function label(): string;

    /**
     * @param  float  $earned   poin yang diperoleh
     * @param  float  $max      poin maksimum
     * @param  array  $options  opsi tambahan khusus tiap strategi
     */
    public function grade(float $earned, float $max, array $options = []): GradeResult;
}
