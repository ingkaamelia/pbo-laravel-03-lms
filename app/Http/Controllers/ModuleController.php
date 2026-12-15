<?php

namespace App\Http\Controllers;

use App\Domain\CourseContentFactory;
use App\Exceptions\LmsException;
use App\Models\Course;
use App\Models\CourseModule;
use App\Services\ProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** CRUD entitas #3: Materi (video / kuis) + tampilan belajar & pengerjaan kuis. */
class ModuleController extends Controller
{
    public function __construct(private ProgressService $progress)
    {
    }

    // ---------- Sisi belajar (semua user) ----------

    public function show(Request $request, Course $course, CourseModule $module): View|RedirectResponse
    {
        abort_unless($module->course_id === $course->id, 404);

        try {
            $this->progress->assertEnrolled($request->user(), $course);
        } catch (LmsException $e) {
            return redirect()->route('courses.show', $course)->with('error', $e->getMessage());
        }

        $module->load('questions');

        return view('modules.show', [
            'course' => $course,
            'module' => $module,
            'content' => CourseContentFactory::fromModel($module), // objek domain (polimorfik)
            'completion' => $request->user()->completions()->where('course_module_id', $module->id)->first(),
        ]);
    }

    public function complete(Request $request, Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id, 404);

        try {
            $this->progress->completeVideo($request->user(), $module);
        } catch (LmsException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Materi ditandai selesai.');
    }

    public function submitQuiz(Request $request, Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id, 404);
        $request->validate(['answers' => ['required', 'array'], 'answers.*' => ['nullable', 'in:a,b,c,d']]);

        try {
            $result = $this->progress->submitQuiz($request->user(), $module, $request->input('answers', []));
        } catch (LmsException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with($result->isPassed() ? 'success' : 'error', sprintf(
            'Nilai kuis: %s (%s). %s',
            $result->getScore()->percentage(),
            $result->getLetter(),
            $result->getNote()
        ));
    }

    // ---------- Sisi admin (CRUD) ----------

    public function create(Course $course): View
    {
        return view('modules.form', [
            'course' => $course,
            'module' => new CourseModule(['type' => 'video', 'position' => $course->modules()->count() + 1, 'passing_score' => 70]),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $module = $course->modules()->create($this->validated($request));

        return redirect()
            ->route($module->type === 'quiz' ? 'modules.edit' : 'courses.show', $module->type === 'quiz' ? [$course, $module] : [$course])
            ->with('success', 'Materi ditambahkan.'.($module->type === 'quiz' ? ' Tambahkan soal di bawah.' : ''));
    }

    public function edit(Course $course, CourseModule $module): View
    {
        abort_unless($module->course_id === $course->id, 404);

        return view('modules.form', ['course' => $course, 'module' => $module->load('questions')]);
    }

    public function update(Request $request, Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id, 404);
        $module->update($this->validated($request));

        return redirect()->route('courses.show', $course)->with('success', 'Materi diperbarui.');
    }

    public function destroy(Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id, 404);
        $module->delete();

        return redirect()->route('courses.show', $course)->with('success', 'Materi dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:video,quiz'],
            'position' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:1000'],
            'video_url' => ['required_if:type,video', 'nullable', 'url', 'max:255'],
            'duration_minutes' => ['required_if:type,video', 'nullable', 'integer', 'min:1', 'max:600'],
            'passing_score' => ['required_if:type,quiz', 'nullable', 'integer', 'min:1', 'max:100'],
            'exam_type' => ['nullable', 'in:kuis,uts,uas'],
            'opens_at' => ['nullable', 'date'],
            'closes_at' => ['nullable', 'date', 'after:opens_at'],
            'max_attempts' => ['nullable', 'integer', 'min:1', 'max:10'],
        ]);

        // Bersihkan field yang tidak relevan untuk tipe terpilih.
        if ($data['type'] === 'video') {
            $data['passing_score'] = null;
            $data['exam_type'] = 'kuis';
            $data['opens_at'] = $data['closes_at'] = $data['max_attempts'] = null;
        } else {
            $data['video_url'] = null;
            $data['duration_minutes'] = null;
            $data['exam_type'] = $data['exam_type'] ?? 'kuis';
            // UTS/UAS secara bawaan hanya boleh dikerjakan 1x.
            if (in_array($data['exam_type'], ['uts', 'uas'], true) && empty($data['max_attempts'])) {
                $data['max_attempts'] = 1;
            }
        }

        return $data;
    }
}
