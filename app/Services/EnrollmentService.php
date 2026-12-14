<?php

namespace App\Services;

use App\Exceptions\AlreadyEnrolledException;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use App\Traits\LogsActivity;

/**
 * Materi 13 - Service Layer: logika bisnis pendaftaran kelas.
 */
class EnrollmentService
{
    use LogsActivity;

    public function isEnrolled(User $user, Course $course): bool
    {
        return Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->exists();
    }

    /** @throws AlreadyEnrolledException */
    public function enroll(User $user, Course $course): Enrollment
    {
        if ($this->isEnrolled($user, $course)) {
            throw new AlreadyEnrolledException($course->title);
        }

        $this->logActivity('Enroll', ['user' => $user->id, 'course' => $course->id]);

        return Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'enrolled_at' => now(),
        ]);
    }

    public function unenroll(User $user, Course $course): void
    {
        Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->delete();
        $this->logActivity('Unenroll', ['user' => $user->id, 'course' => $course->id]);
    }
}
