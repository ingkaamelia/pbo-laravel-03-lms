<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Satu pertemuan kuliah yang dapat dipresensi. */
class AttendanceSession extends Model
{
    protected $fillable = ['course_id', 'meeting_number', 'title', 'meeting_date', 'is_open'];

    protected function casts(): array
    {
        return ['meeting_date' => 'date', 'is_open' => 'boolean'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}
