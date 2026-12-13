<?php

namespace App\Domain;

/**
 * Materi 2-3: representasi satu soal kuis (property + method perilaku).
 */
class QuizQuestion
{
    /**
     * @param  array<string,string>  $options  contoh ['a' => 'PHP', 'b' => 'Java', ...]
     */
    public function __construct(
        private string $text,
        private array $options,
        private string $correctKey,
        private int $points = 1,
        private int|string|null $id = null,
    ) {
    }

    public function getId(): int|string|null
    {
        return $this->id;
    }

    public function getText(): string
    {
        return $this->text;
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    public function getPoints(): int
    {
        return $this->points;
    }

    public function isCorrect(?string $answerKey): bool
    {
        return $answerKey !== null && strtolower($answerKey) === strtolower($this->correctKey);
    }
}
