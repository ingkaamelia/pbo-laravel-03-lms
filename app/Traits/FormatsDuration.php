<?php

namespace App\Traits;

/**
 * Materi 10 - Trait: perilaku reusable untuk memformat durasi.
 */
trait FormatsDuration
{
    public function formatDuration(int $minutes): string
    {
        if ($minutes < 60) {
            return $minutes.' menit';
        }

        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        return $rest === 0 ? "{$hours} jam" : "{$hours} jam {$rest} menit";
    }
}
