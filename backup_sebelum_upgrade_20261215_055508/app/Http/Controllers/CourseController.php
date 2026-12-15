<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Services\EnrollmentService;
use App\Services\ProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** CRUD entitas #2: Kelas (admin) + katalog, pencarian & filter (semua user). */
class CourseController extends Controller
{
    public function __construct(
        private ProgressService $progress,
        private EnrollmentService $enrollments,
    ) {
    }

    public function index(Request $request): View
    {
        $courses = Course::with(['category', 'instructor'])
            ->withCount(['modules', 'students'])
            ->when(! $request->user()->isAdmin(), fn ($q) => $q->where('is_published', true))
            ->filter($request->query('q'), $request->query('category_id'))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('courses.index', [
            'courses' => $courses,
            'categories' => Category::orderBy('name')->get(),
            'enrolledIds' => $request->user()->enrolledCourses()->pluck('courses.id')->all(),
        ]);
    }

    public function show(Request $request, Course $course): View
    {
        $user = $request->user();
        $course->load(['category', 'instructor', 'modules', 'assignments', 'announcements.author']);

        $enrolled = $user->isAdmin() || $this->enrollments->isEnrolled($user, $course);

        return view('courses.show', [
            'course' => $course,
            'enrolled' => $enrolled,
            'completions' => $enrolled && ! $user->isAdmin() ? $this->progress->completionsFor($user, $course) : [],
            'percentage' => $user->isAdmin() ? null : $this->progress->percentage($user, $course),
        ]);
    }

    public function create(): View
    {
        return view('courses.form', ['course' => new Course(['is_published' => true]), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $course = Course::create($this->validated($request) + ['instructor_id' => $request->user()->id]);

        return redirect()->route('courses.show', $course)->with('success', 'Kelas dibuat. Silakan tambahkan materi.');
    }

    public function edit(Course $course): View
    {
        return view('courses.form', ['course' => $course, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->update($this->validated($request, $course));

        return redirect()->route('courses.show', $course)->with('success', 'Kelas diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Kelas dihapus.');
    }

    /** Fitur pembeda: sertifikat penyelesaian (hanya jika progres 100%). */
    public function certificate(Request $request, Course $course): View|RedirectResponse
    {
        $user = $request->user();
        if ($this->progress->percentage($user, $course) < 100) {
            return redirect()->route('courses.show', $course)->with('error', 'Selesaikan semua materi untuk mendapatkan sertifikat.');
        }

        return view('courses.certificate', ['course' => $course->load('instructor'), 'user' => $user]);
    }

    private function validated(Request $request, ?Course $course = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'code' => ['required', 'string', 'max:20', Rule::unique('courses', 'code')->ignore($course?->id)],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
