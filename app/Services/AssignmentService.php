<?php

namespace App\Services;

use App\Domain\GradeResult;
use App\Exceptions\SubmissionLockedException;
use App\Interfaces\GradingInterface;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\User;
use App\Services\Grading\ManualGrader;
use App\Traits\LogsActivity;

/**
 * Materi 13 - Service Layer: pengumpulan & penilaian tugas.
 */
class AssignmentService
{
    use LogsActivity;

    public function __construct(
        private ProgressService $progress,
        private GradingInterface $grader = new ManualGrader(),
    ) {
    }

    /**
     * @throws \App\Exceptions\NotEnrolledException
     * @throws SubmissionLockedException
     */
    public function submit(User $user, Assignment $assignment, array $data): Submission
    {
        $this->progress->assertEnrolled($user, $assignment->course);

        $existing = Submission::where('assignment_id', $assignment->id)->where('user_id', $user->id)->first();
        if ($existing && $existing->graded_at !== null) {
            throw new SubmissionLockedException();
        }

        $this->logActivity('Submit tugas', ['user' => $user->id, 'assignment' => $assignment->id]);

        return Submission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'user_id' => $user->id],
            [
                'content' => $data['content'] ?? null,
                'link_url' => $data['link_url'] ?? null,
                'file_path' => $data['file_path'] ?? ($existing?->file_path),
                'submitted_at' => now(),
                'is_late' => $assignment->isPastDue(),
            ],
        );
    }

    /**
     * @throws \App\Exceptions\InvalidScoreException
     */
    public function grade(Submission $submission, float $rawScore, ?string $feedback = null): GradeResult
    {
        $assignment = $submission->assignment;

        $result = $this->grader->grade($rawScore, (float) $assignment->max_score, [
            'late' => $submission->is_late,
            'penalty_percent' => (float) $assignment->late_penalty_percent,
        ]);

        $submission->update([
            'raw_score' => $rawScore,
            'score' => $result->getScore()->getValue(),
            'feedback' => $feedback,
            'graded_at' => now(),
        ]);

        $this->logActivity('Nilai tugas', ['submission' => $submission->id, 'score' => $result->getScore()->getValue()]);

        return $result;
    }
}
