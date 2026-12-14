<?php

namespace App\Domain;

use App\Traits\FormatsDuration;
use InvalidArgumentException;

/**
 * Materi 8 - Abstraction : abstract class, TIDAK dapat di-instansiasi langsung.
 * Materi 5 - Encapsulation: property private + getter/setter bervalidasi.
 * Materi 4 - Constructor.
 * Materi 10 - Trait, static property, final method.
 *
 * Child class: VideoModule, QuizModule (Materi 6 - Inheritance).
 */
abstract class CourseContent
{
    use FormatsDuration;

    private static int $instanceCount = 0;

    private string $title;

    private int $position;

    public function __construct(string $title, int $position = 1)
    {
        $this->setTitle($title);
        $this->setPosition($position);
        self::$instanceCount++;
    }

    // ---- Encapsulation: getter & setter ----

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $title = trim($title);
        if ($title === '') {
            throw new InvalidArgumentException('Judul materi tidak boleh kosong.');
        }
        $this->title = $title;
    }

    public function getPosition(): int
    {
        return $this->position;
    }

    public function setPosition(int $position): void
    {
        if ($position < 1) {
            throw new InvalidArgumentException('Urutan materi minimal 1.');
        }
        $this->position = $position;
    }

    // ---- Abstraction: kerangka yang WAJIB diisi child class ----

    abstract public function type(): string;

    abstract public function estimatedMinutes(): int;

    /** Apakah materi dianggap selesai? $scorePercentage hanya relevan untuk kuis. */
    abstract public function isCompleted(?float $scorePercentage = null): bool;

    // ---- Final + Static ----

    final public function summary(): string
    {
        return sprintf(
            '#%d %s [%s] ~ %s',
            $this->position,
            $this->title,
            strtoupper($this->type()),
            $this->formatDuration($this->estimatedMinutes())
        );
    }

    public static function instanceCount(): int
    {
        return self::$instanceCount;
    }
}
