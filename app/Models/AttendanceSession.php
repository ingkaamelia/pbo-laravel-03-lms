<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttendanceSession extends Model
{
    protected $fillable = ['course_id', 'meeting_number', 'title', 'meeting_date', 'is_open', 'opened_at', 'duration_minutes'];

    protected function casts(): array
    {
        return ['meeting_date' => 'date', 'is_open' => 'boolean', 'opened_at' => 'datetime', 'duration_minutes' => 'integer'];
    }

    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
    public function attendances(): HasMany { return $this->hasMany(Attendance::class); }
}
