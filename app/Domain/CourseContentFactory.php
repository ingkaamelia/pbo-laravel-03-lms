<?php

namespace App\Domain;

use App\Models\CourseModule;
use InvalidArgumentException;

/**
 * Materi 12 - jembatan Objek <-> Database:
 * mengubah baris tabel (Eloquent) menjadi objek domain yang berperilaku.
 */
class CourseContentFactory
{
    public static function fromModel(CourseModule $module): CourseContent
    {
        return match ($module->type) {
            'video' => new VideoModule(
                $module->title,
                (int) $module->position,
                (string) $module->video_url,
                max(1, (int) $module->duration_minutes),
            ),
            'quiz' => new QuizModule(
                $module->title,
                (int) $module->position,
                (float) ($module->passing_score ?? 70),
                $module->questions->map(fn ($q) => new QuizQuestion(
                    $q->question,
                    ['a' => $q->option_a, 'b' => $q->option_b, 'c' => $q->option_c, 'd' => $q->option_d],
                    $q->correct_option,
                    (int) $q->points,
                    $q->id,
                ))->all(),
            ),
            default => throw new InvalidArgumentException("Tipe materi tidak dikenal: {$module->type}"),
        };
    }
}
