<?php

namespace App\Http\Controllers;

use App\Models\Course;

class AttendanceController extends Controller
{
public function index(Course $course)
{
    $sessions = $course->attendanceSessions()->get();
    $summary = [$summary = [
    'hadir' => 0,
    'izin' => 0,
    'sakit' => 0,
    'alpa' => 0,
];];

    return view('attendance.index', compact('course', 'sessions', 'summary'));
}
}