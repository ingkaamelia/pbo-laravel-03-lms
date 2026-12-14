<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Soal kuis (bagian dari CRUD Materi bertipe quiz). */
class QuestionController extends Controller
{
    public function store(Request $request, Course $course, CourseModule $module): RedirectResponse
    {
        abort_unless($module->course_id === $course->id && $module->type === 'quiz', 404);

        $data = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'option_a' => ['required', 'string', 'max:255'],
            'option_b' => ['required', 'string', 'max:255'],
            'option_c' => ['required', 'string', 'max:255'],
            'option_d' => ['required', 'string', 'max:255'],
            'correct_option' => ['required', 'in:a,b,c,d'],
            'points' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $module->questions()->create($data);

        return back()->with('success', 'Soal ditambahkan.');
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        return back()->with('success', 'Soal dihapus.');
    }
}
