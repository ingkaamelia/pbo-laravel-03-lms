<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseModule extends Model
{
    protected $fillable = [
        'course_id', 'title', 'type', 'position', 'description',
        'video_url', 'duration_minutes', 'passing_score',
        'exam_type', 'opens_at', 'closes_at', 'max_attempts',
    ];

    public const EXAM_LABELS = ['kuis' => 'Kuis', 'uts' => 'UTS', 'uas' => 'UAS'];

    protected function casts(): array
    {
        return ['opens_at' => 'datetime', 'closes_at' => 'datetime'];
    }

    /** kuis | uts | uas (materi lama tanpa nilai dianggap kuis). */
    public function examType(): string
    {
        return $this->exam_type ?: 'kuis';
    }

    public function examLabel(): string
    {
        return self::EXAM_LABELS[$this->examType()] ?? 'Kuis';
    }

    /** Hanya UTS/UAS yang disebut "ujian". */
    public function isExam(): bool
    {
        return $this->type === 'quiz' && in_array($this->examType(), ['uts', 'uas'], true);
    }

    /** belum-buka | buka | tutup */
    public function windowState(): string
    {
        if ($this->opens_at && now()->lt($this->opens_at)) {
            return 'belum-buka';
        }
        if ($this->closes_at && now()->gt($this->closes_at)) {
            return 'tutup';
        }

        return 'buka';
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function completions(): HasMany
    {
        return $this->hasMany(ModuleCompletion::class);
    }
}
