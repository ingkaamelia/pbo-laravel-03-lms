<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request, Course $course): View|RedirectResponse
    {
        $user = $request->user();
        if (! $user->isAdmin() && ! $course->students()->whereKey($user->id)->exists()) {
            return redirect()->route('courses.show', $course)->with('error', 'Daftar kelas ini terlebih dahulu untuk melihat absensi.');
        }

        $sessions = $course->attendanceSessions()->with(['attendances.user'])->get();
        foreach ($sessions as $session) {
            $session->remaining_seconds = $session->is_open && $session->opened_at
                ? max(0, ($session->duration_minutes * 60) - $session->opened_at->diffInSeconds(now()))
                : 0;
            $session->window_active = $session->is_open && (! $session->opened_at || $session->remaining_seconds > 0);
        }
        $summary = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0, 'percent' => 0];
        if (! $user->isAdmin()) {
            foreach ($sessions as $session) {
                $status = $session->attendances->firstWhere('user_id', $user->id)?->status;
                if ($status && isset($summary[$status])) $summary[$status]++;
            }
            $summary['percent'] = $sessions->count() ? round($summary['hadir'] / $sessions->count() * 100) : 0;
        }

        return view('attendance.index', compact('course', 'sessions', 'summary'));
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate([
            'meeting_number' => ['required', 'integer', 'min:1', 'max:255', Rule::unique('attendance_sessions', 'meeting_number')->where(fn ($query) => $query->where('course_id', $course->id))],
            'title' => ['required', 'string', 'max:255'],
            'meeting_date' => ['required', 'date'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:180'],
        ]);
        $data['duration_minutes'] = $data['duration_minutes'] ?? 5;
        $data['is_open'] = false;
        $data['opened_at'] = null;
        $course->attendanceSessions()->create($data);

        return back()->with('success', 'Sesi absensi berhasil dibuat. Buka sesi saat perkuliahan dimulai.');
    }

    public function show(Request $request, Course $course, AttendanceSession $attendanceSession): View
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_unless($attendanceSession->course_id === $course->id, 404);
        $students = $course->students()->orderBy('name')->get();
        $records = $attendanceSession->attendances()->get()->keyBy('user_id');
        $session = $attendanceSession;

        return view('attendance.show', compact('course', 'session', 'students', 'records'));
    }

    public function update(Request $request, Course $course, AttendanceSession $attendanceSession): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_unless($attendanceSession->course_id === $course->id, 404);
        $data = $request->validate([
            'status' => ['required', 'array'],
            'status.*' => ['required', Rule::in(array_keys(Attendance::STATUSES))],
            'note' => ['nullable', 'array'],
            'note.*' => ['nullable', 'string', 'max:150'],
        ]);

        DB::transaction(function () use ($course, $attendanceSession, $data) {
            foreach ($data['status'] as $userId => $status) {
                if (! $course->students()->whereKey($userId)->exists()) abort(422, 'Mahasiswa bukan peserta mata kuliah ini.');
                Attendance::updateOrCreate(
                    ['attendance_session_id' => $attendanceSession->id, 'user_id' => $userId],
                    ['status' => $status, 'note' => $data['note'][$userId] ?? null, 'recorded_at' => now()],
                );
            }
        });

        return back()->with('success', 'Presensi mahasiswa berhasil disimpan.');
    }

    public function toggle(Request $request, Course $course, AttendanceSession $attendanceSession): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_unless($attendanceSession->course_id === $course->id, 404);
        $expired = $attendanceSession->opened_at && $attendanceSession->opened_at->copy()->addMinutes($attendanceSession->duration_minutes)->isPast();
        $opening = ! $attendanceSession->is_open || ! $attendanceSession->opened_at || $expired;
        $attendanceSession->update(['is_open' => $opening, 'opened_at' => $opening ? now() : $attendanceSession->opened_at]);

        return back()->with('success', $attendanceSession->is_open ? 'Absensi dibuka.' : 'Absensi ditutup.');
    }

    public function destroy(Request $request, Course $course, AttendanceSession $attendanceSession): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_unless($attendanceSession->course_id === $course->id, 404);
        $attendanceSession->delete();

        return back()->with('success', 'Sesi absensi dihapus.');
    }

    public function present(Request $request, Course $course, AttendanceSession $attendanceSession): RedirectResponse
    {
        abort_unless($attendanceSession->course_id === $course->id, 404);
        $user = $request->user();
        if ($user->isAdmin() || ! $course->students()->whereKey($user->id)->exists()) {
            return back()->with('error', 'Hanya mahasiswa yang terdaftar di mata kuliah ini yang dapat mengisi absensi.');
        }

        $expired = $attendanceSession->opened_at && $attendanceSession->opened_at->copy()->addMinutes($attendanceSession->duration_minutes)->isPast();
        if (! $attendanceSession->is_open || $expired) {
            $attendanceSession->update(['is_open' => false]);
            return back()->with('error', 'Waktu absensi sudah habis atau sesi ditutup.');
        }
        if ($attendanceSession->attendances()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Kehadiran untuk pertemuan ini sudah tercatat.');
        }

        DB::transaction(fn () => Attendance::create([
            'attendance_session_id' => $attendanceSession->id,
            'user_id' => $user->id,
            'status' => 'hadir',
            'recorded_at' => now(),
        ]));

        return back()->with('success', 'Kehadiran berhasil dicatat.');
    }
}