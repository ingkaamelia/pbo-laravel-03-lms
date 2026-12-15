<?php

namespace App\Http\Controllers;

use App\Models\Course;

class AttendanceController extends Controller
{
public function index(Course $course)
{
    $sessions = $course->attendanceSessions()->get();
    $summary = [];

    return view('attendance.index', compact('course', 'sessions', 'summary'));
}
}