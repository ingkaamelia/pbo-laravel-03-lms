<?php

namespace App\Http\Controllers;

use App\Exceptions\LmsException;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Fitur Presensi: dosen membuat pertemuan & mengelola kehadiran, mahasiswa absen mandiri. */
class AttendanceController extends Controller
{
    public function __construct(private AttendanceService $attendance)
    {
    }

    /** Daftar pertemuan + rekap. Tampilan berbeda untuk dosen dan mahasiswa. */
    public function index(Request $request, Course $course): View|RedirectResponse
    {
        $user = $request->user();
        $sessions = $course->attendanceSessions()->get();

        if ($user->isAdmin()) {
            return view('attendance.index', [
                'course' => $course,
                'sessions' => $sessions,
                'students' => $course->students()->orderBy('name')->get(),
                'matrix' => $this->attendance->matrix($course),
                'nextNumber' => ($sessions->max('meeting_number') ?? 0) + 1,
            ]);
        }

        if (! $course->students()->where('users.id', $user->id)->exists()) {
            return redirect()->route('courses.show', $course)->with('error', 'Daftar kelas terlebih dahulu untuk melihat presensi.');
        }

        return view('attendance.index', [
            'course' => $course,
            'sessions' => $sessions,
            'mine' => Attendance::where('user_id', $user->id)->whereIn('attendance_session_id', $sessions->pluck('id'))->get()->keyBy('attendance_session_id'),
            'summary' => $this->attendance->summary($user, $course),
        ]);
    }

    // ---------- Dosen ----------

    public function store(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'meeting_number' => ['required', 'integer', 'min:1', 'max:60', Rule::unique('attendance_sessions')->where('course_id', $course->id)],
            'title' => ['required', 'string', 'max:150'],
            'meeting_date' => ['required', 'date'],
        ]);

        $course->attendanceSessions()->create($data + ['is_open' => false]);

        return back()->with('success', 'Pertemuan ke-'.$data['meeting_number'].' dibuat. Klik "Buka presensi" agar mahasiswa bisa absen.');
    }

    public function show(Course $course, AttendanceSession $attendanceSession): View
    {
        abort_unless($attendanceSession->course_id === $course->id, 404);

        return view('attendance.show', [
            'course' => $course,
            'session' => $attendanceSession,
            'students' => $course->students()->orderBy('name')->get(),
            'records' => $attendanceSession->attendances()->get()->keyBy('user_id'),
        ]);
    }

    public function toggle(Course $course, AttendanceSession $attendanceSession): RedirectResponse
    {
        abort_unless($attendanceSession->course_id === $course->id, 404);
        $attendanceSession->update(['is_open' => ! $attendanceSession->is_open]);

        return back()->with('success', $attendanceSession->is_open ? 'Presensi dibuka.' : 'Presensi ditutup.');
    }

    public function update(Request $request, Course $course, AttendanceSession $attendanceSession): RedirectResponse
    {
        abort_unless($attendanceSession->course_id === $course->id, 404);
        $request->validate([
            'status' => ['required', 'array'],
            'status.*' => ['required', Rule::in(array_keys(Attendance::STATUSES))],
            'note' => ['nullable', 'array'],
            'note.*' => ['nullable', 'string', 'max:150'],
        ]);

        $count = $this->attendance->bulkUpdate($attendanceSession, $request->input('status', []), $request->input('note', []));

        return back()->with('success', "Presensi {$count} mahasiswa disimpan.");
    }

    public function destroy(Course $course, AttendanceSession $attendanceSession): RedirectResponse
    {
        abort_unless($attendanceSession->course_id === $course->id, 404);
        $attendanceSession->delete();

        return redirect()->route('attendance.index', $course)->with('success', 'Pertemuan dihapus.');
    }

    // ---------- Mahasiswa ----------

    public function present(Request $request, Course $course, AttendanceSession $attendanceSession): RedirectResponse
    {
        abort_unless($attendanceSession->course_id === $course->id, 404);

        try {
            $this->attendance->markPresent($request->user(), $attendanceSession);
        } catch (LmsException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Presensi berhasil: Anda tercatat hadir.');
    }
}
