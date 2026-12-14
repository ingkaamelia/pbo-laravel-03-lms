<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** CRUD entitas #4: Tugas (admin) + daftar/filter tugas (semua user). */
class AssignmentController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $assignments = Assignment::with('course')
            ->when(! $user->isAdmin(), fn ($q) => $q->whereIn('course_id', $user->enrolledCourses()->pluck('courses.id')))
            ->when($request->query('course_id'), fn ($q, $id) => $q->where('course_id', $id))
            ->when($request->query('q'), fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->orderBy('due_at')
            ->paginate(10)
            ->withQueryString();

        $submissions = $user->submissions()->whereIn('assignment_id', $assignments->pluck('id'))->get()->keyBy('assignment_id');

        return view('assignments.index', [
            'assignments' => $assignments,
            'submissions' => $submissions,
            'courses' => $user->isAdmin() ? Course::orderBy('title')->get() : $user->enrolledCourses()->orderBy('title')->get(),
        ]);
    }

    public function show(Request $request, Assignment $assignment): View
    {
        $user = $request->user();
        $assignment->load('course');

        return view('assignments.show', [
            'assignment' => $assignment,
            'submission' => $user->isAdmin() ? null : $assignment->submissions()->where('user_id', $user->id)->first(),
            'submissions' => $user->isAdmin() ? $assignment->submissions()->with('user')->latest('submitted_at')->get() : collect(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('assignments.form', [
            'assignment' => new Assignment(['course_id' => $request->query('course_id'), 'max_score' => 100, 'late_penalty_percent' => 10, 'due_at' => now()->addWeek()]),
            'courses' => Course::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $assignment = Assignment::create($this->validated($request));

        return redirect()->route('assignments.show', $assignment)->with('success', 'Tugas dibuat.');
    }

    public function edit(Assignment $assignment): View
    {
        return view('assignments.form', ['assignment' => $assignment, 'courses' => Course::orderBy('title')->get()]);
    }

    public function update(Request $request, Assignment $assignment): RedirectResponse
    {
        $assignment->update($this->validated($request));

        return redirect()->route('assignments.show', $assignment)->with('success', 'Tugas diperbarui.');
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        $assignment->delete();

        return redirect()->route('assignments.index')->with('success', 'Tugas dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:3000'],
            'due_at' => ['required', 'date'],
            'max_score' => ['required', 'integer', 'min:1', 'max:1000'],
            'late_penalty_percent' => ['required', 'integer', 'min:0', 'max:100'],
        ]);
    }
}
