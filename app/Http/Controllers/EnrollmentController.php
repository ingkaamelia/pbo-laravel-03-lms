<?php

namespace App\Http\Controllers;

use App\Exceptions\LmsException;
use App\Models\Course;
use App\Services\EnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function __construct(private EnrollmentService $enrollments)
    {
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        try {
            $this->enrollments->enroll($request->user(), $course);
        } catch (LmsException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('courses.show', $course)->with('success', 'Berhasil mendaftar kelas.');
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        $this->enrollments->unenroll($request->user(), $course);

        return redirect()->route('courses.index')->with('success', 'Anda keluar dari kelas.');
    }
}
