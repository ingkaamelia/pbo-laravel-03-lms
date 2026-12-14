<?php

namespace App\Services;

use App\Domain\GradeScale;
use App\Models\Course;
use App\Models\ModuleCompletion;
use App\Models\Submission;

/**
 * Materi 13 - Service Layer: rekap nilai & progres per kelas.
 * Nilai akhir = rata-rata (persentase tugas ter-nilai + persentase kuis).
 */
class ReportService
{
    public function __construct(private ProgressService $progress)
    {
    }

    /** @return array<int,array<string,mixed>> */
    public function courseRows(Course $course): array
    {
        $moduleIds = $course->modules()->pluck('id');
        $rows = [];

        foreach ($course->students()->orderBy('name')->get() as $student) {
            $assignmentPcts = Submission::with('assignment')
                ->where('user_id', $student->id)
                ->whereNotNull('score')
                ->whereHas('assignment', fn ($q) => $q->where('course_id', $course->id))
                ->get()
                ->map(fn (Submission $s) => $s->score / $s->assignment->max_score * 100);

            $quizPcts = ModuleCompletion::where('user_id', $student->id)
                ->whereIn('course_module_id', $moduleIds)
                ->whereNotNull('score')
                ->pluck('score');

            $all = $assignmentPcts->concat($quizPcts);
            $final = $all->isEmpty() ? null : round($all->avg(), 1);

            $rows[] = [
                'npm' => $student->npm,
                'name' => $student->name,
                'progress' => $this->progress->percentage($student, $course),
                'assignment_avg' => $assignmentPcts->isEmpty() ? null : round($assignmentPcts->avg(), 1),
                'quiz_avg' => $quizPcts->isEmpty() ? null : round($quizPcts->avg(), 1),
                'final' => $final,
                'letter' => $final === null ? '-' : GradeScale::letter($final),
            ];
        }

        return $rows;
    }

    /** Isi CSV (string) untuk diunduh. */
    public function toCsv(Course $course): string
    {
        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['NPM', 'Nama', 'Progres (%)', 'Rata-rata Tugas', 'Rata-rata Kuis', 'Nilai Akhir', 'Huruf']);
        foreach ($this->courseRows($course) as $r) {
            fputcsv($out, [$r['npm'], $r['name'], $r['progress'], $r['assignment_avg'], $r['quiz_avg'], $r['final'], $r['letter']]);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return $csv;
    }
}
