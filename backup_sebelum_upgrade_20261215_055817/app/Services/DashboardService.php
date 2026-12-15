<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Enrollment;
use App\Models\Submission;
use App\Models\User;

/**
 * Materi 13 - Service Layer: data ringkasan dashboard sesuai role.
 */
class DashboardService
{
    public function __construct(private ProgressService $progress)
    {
    }

    public function forAdmin(): array
    {
        return [
            'students' => User::where('role', 'user')->count(),
            'courses' => Course::count(),
            'enrollments' => Enrollment::count(),
            'pending' => Submission::whereNull('graded_at')->count(),
            'recent' => Submission::with(['user', 'assignment.course'])->latest('submitted_at')->limit(5)->get(),
        ];
    }

    public function forStudent(User $user): array
    {
        $courses = $user->enrolledCourses()->get()->each(function (Course $course) use ($user) {
            $course->progress = $this->progress->percentage($user, $course);
        });

        $courseIds = $courses->pluck('id');
        $submittedIds = Submission::where('user_id', $user->id)->pluck('assignment_id');

        return [
            'courses' => $courses,
            'upcoming' => Assignment::with('course')
                ->whereIn('course_id', $courseIds)
                ->whereNotIn('id', $submittedIds)
                ->where('due_at', '>=', now())
                ->orderBy('due_at')
                ->limit(5)
                ->get(),
            'average' => $this->averageScore($user),
            // Ujian UTS/UAS yang belum ditutup pada kelas yang diikuti.
            'exams' => CourseModule::with('course')
                ->whereIn('course_id', $courseIds)
                ->whereIn('exam_type', ['uts', 'uas'])
                ->where(fn ($q) => $q->whereNull('closes_at')->orWhere('closes_at', '>=', now()))
                ->orderBy('opens_at')
                ->limit(5)
                ->get(),
            // Sesi presensi yang sedang dibuka dosen.
            'openAttendance' => AttendanceSession::with('course')
                ->whereIn('course_id', $courseIds)
                ->where('is_open', true)
                ->get(),
        ];
    }

    private function averageScore(User $user): ?float
    {
        $graded = Submission::with('assignment')->where('user_id', $user->id)->whereNotNull('score')->get();
        if ($graded->isEmpty()) {
            return null;
        }

        return round($graded->avg(fn (Submission $s) => $s->score / $s->assignment->max_score * 100), 1);
    }
}
