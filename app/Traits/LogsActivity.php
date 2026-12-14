<?php

namespace App\Traits;

use App\Services\ActivityLogger;

/**
 * Materi 10 - Trait: mencatat aktivitas bisnis dari class manapun.
 */
trait LogsActivity
{
    private ?ActivityLogger $activityLogger = null;

    protected function logActivity(string $message, array $context = []): void
    {
        $this->activityLogger ??= new ActivityLogger(static::class);
        $this->activityLogger->record($message, $context);
    }
}
