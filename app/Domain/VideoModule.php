<?php

namespace App\Domain;

use InvalidArgumentException;

/**
 * Materi 6 - Inheritance (child #1 dari CourseContent).
 * Materi 7 - Polymorphism: override type(), estimatedMinutes(), isCompleted().
 */
class VideoModule extends CourseContent
{
    public function __construct(
        string $title,
        int $position,
        private string $videoUrl,
        private int $durationMinutes,
    ) {
        parent::__construct($title, $position);

        if ($durationMinutes < 1) {
            throw new InvalidArgumentException('Durasi video minimal 1 menit.');
        }
    }

    public function type(): string
    {
        return 'video';
    }

    public function estimatedMinutes(): int
    {
        return $this->durationMinutes;
    }

    /** Video dianggap selesai ketika mahasiswa menandainya selesai ditonton. */
    public function isCompleted(?float $scorePercentage = null): bool
    {
        return true;
    }

    public function getVideoUrl(): string
    {
        return $this->videoUrl;
    }

    /** Ubah URL YouTube biasa menjadi URL embed. */
    public function embedUrl(): string
    {
        if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/)([\w-]{11})~', $this->videoUrl, $m)) {
            return 'https://www.youtube.com/embed/'.$m[1];
        }

        return $this->videoUrl;
    }
}
