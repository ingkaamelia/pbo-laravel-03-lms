<?php

namespace App\Services;

use App\Domain\CourseContentFactory;
use App\Domain\GradeResult;
use App\Domain\QuizModule;
use App\Exceptions\ExamNotAvailableException;
use App\Exceptions\NotEnrolledException;
use App\Interfaces\GradingInterface;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\ModuleCompletion;
use App\Models\User;
use App\Services\Grading\QuizAutoGrader;
use App\Traits\LogsActivity;
use InvalidArgumentException;

/**
 * Materi 13 - Service Layer: progres belajar + penilaian kuis otomatis.
 */
class ProgressService
{
    use LogsActivity;

    public function __construct(
        private EnrollmentService $enrollments,
        private GradingInterface $quizGrader = new QuizAutoGrader(),
    ) {
    }

    /** @throws NotEnrolledException */
    public function assertEnrolled(User $user, Course $course): void
    {
        if (! $user->isAdmin() && ! $this->enrollments->isEnrolled($user, $course)) {
            throw new NotEnrolledException($course->title);
        }
    }

    /** Persentase modul yang sudah diselesaikan (0-100). */
    public function percentage(User $user, Course $course): float
    {
        $total = $course->modules()->count();
        if ($total === 0) {
            return 0.0;
        }

        $done = ModuleCompletion::where('user_id', $user->id)
            ->where('completed', true)
            ->whereIn('course_module_id', $course->modules()->pluck('id'))
            ->count();

        return round($done / $total * 100, 1);
    }

    /** @return array<int,ModuleCompletion> keyed by course_module_id */
    public function completionsFor(User $user, Course $course): array
    {
        return ModuleCompletion::where('user_id', $user->id)
            ->whereIn('course_module_id', $course->modules()->pluck('id'))
            ->get()
            ->keyBy('course_module_id')
            ->all();
    }

    /**
     * Ujian/kuis hanya bisa dikerjakan pada jadwal buka-tutup dan selama batas percobaan belum habis.
     *
     * @throws ExamNotAvailableException
     */
    public function assertExamAvailable(User $user, CourseModule $module): void
    {
        if ($user->isAdmin()) {
            return;
        }

        $label = $module->examLabel();
        $state = $module->windowState();
        if ($state === 'belum-buka') {
            throw new ExamNotAvailableException("{$label} belum dibuka. Jadwal buka: ".$module->opens_at->translatedFormat('d M Y H:i').'.');
        }
        if ($state === 'tutup') {
            throw new ExamNotAvailableException("{$label} sudah ditutup pada ".$module->closes_at->translatedFormat('d M Y H:i').'.');
        }

        if ($module->max_attempts) {
            $attempts = (int) ModuleCompletion::where('user_id', $user->id)->where('course_module_id', $module->id)->value('attempts');
            if ($attempts >= $module->max_attempts) {
                throw new ExamNotAvailableException("Batas percobaan {$label} ({$module->max_attempts}x) sudah habis.");
            }
        }
    }

    /** Tandai materi video selesai. */
    public function completeVideo(User $user, CourseModule $module): ModuleCompletion
    {
        $this->assertEnrolled($user, $module->course);

        $content = CourseContentFactory::fromModel($module);
        if ($content->type() !== 'video') {
            throw new InvalidArgumentException('Hanya materi video yang dapat ditandai selesai manual.');
        }

        $this->logActivity('Video selesai', ['user' => $user->id, 'module' => $module->id]);

        return ModuleCompletion::updateOrCreate(
            ['user_id' => $user->id, 'course_module_id' => $module->id],
            ['completed' => $content->isCompleted(), 'completed_at' => now()],
        );
    }

    /**
     * Nilai kuis otomatis.
     *
     * @param  array<int|string,string>  $answers  [id soal => 'a'|'b'|'c'|'d']
     */
    public function submitQuiz(User $user, CourseModule $module, array $answers): GradeResult
    {
        $this->assertEnrolled($user, $module->course);

        $module->loadMissing('questions');
        $content = CourseContentFactory::fromModel($module);
        if (! $content instanceof QuizModule) {
            throw new InvalidArgumentException('Materi ini bukan kuis.');
        }

        $this->assertExamAvailable($user, $module);

        $result = $this->quizGrader->grade(
            $content->evaluate($answers),
            max(1, $content->totalPoints()),
            ['passing' => $content->getPassingScore()],
        );

        $percentage = $result->getScore()->percentage();
        $existing = ModuleCompletion::where('user_id', $user->id)->where('course_module_id', $module->id)->first();
        $best = max($percentage, (float) ($existing?->score ?? 0));

        ModuleCompletion::updateOrCreate(
            ['user_id' => $user->id, 'course_module_id' => $module->id],
            [
                'score' => $best,
                'attempts' => ($existing?->attempts ?? 0) + 1,
                'completed' => $content->isCompleted($best),
                'completed_at' => $content->isCompleted($best) ? now() : null,
            ],
        );

        $this->logActivity('Kuis dikerjakan', ['user' => $user->id, 'module' => $module->id, 'score' => $percentage]);

        return $result;
    }
}
