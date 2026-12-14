<?php

namespace App\Domain;

use InvalidArgumentException;

/**
 * Materi 6 - Inheritance (child #2 dari CourseContent).
 * Materi 7 - Polymorphism: perilaku berbeda dari VideoModule untuk method yang sama.
 */
class QuizModule extends CourseContent
{
    /** @var QuizQuestion[] */
    private array $questions = [];

    /**
     * @param  QuizQuestion[]  $questions
     */
    public function __construct(
        string $title,
        int $position,
        private float $passingScore = 70.0,
        array $questions = [],
    ) {
        parent::__construct($title, $position);

        if ($passingScore < 0 || $passingScore > 100) {
            throw new InvalidArgumentException('Nilai kelulusan harus 0 - 100.');
        }

        foreach ($questions as $question) {
            $this->addQuestion($question);
        }
    }

    public function type(): string
    {
        return 'quiz';
    }

    /** Estimasi: 2 menit per soal. */
    public function estimatedMinutes(): int
    {
        return max(1, count($this->questions) * 2);
    }

    /** Kuis selesai hanya jika nilai >= nilai kelulusan. */
    public function isCompleted(?float $scorePercentage = null): bool
    {
        return $scorePercentage !== null && $scorePercentage >= $this->passingScore;
    }

    public function addQuestion(QuizQuestion $question): void
    {
        $this->questions[] = $question;
    }

    /** @return QuizQuestion[] */
    public function getQuestions(): array
    {
        return $this->questions;
    }

    public function getPassingScore(): float
    {
        return $this->passingScore;
    }

    public function totalPoints(): int
    {
        return array_sum(array_map(fn (QuizQuestion $q) => $q->getPoints(), $this->questions));
    }

    /**
     * Hitung poin dari jawaban.
     *
     * @param  array<int|string,string>  $answers  [id soal => kunci jawaban]
     */
    public function evaluate(array $answers): float
    {
        $earned = 0;
        foreach ($this->questions as $question) {
            if ($question->isCorrect($answers[$question->getId()] ?? null)) {
                $earned += $question->getPoints();
            }
        }

        return (float) $earned;
    }
}
