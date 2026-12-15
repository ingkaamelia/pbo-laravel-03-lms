<?php

namespace App\Services;

use App\Exceptions\AttendanceClosedException;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\User;
use App\Traits\LogsActivity;
use Illuminate\Support\Collection;

/**
 * Service Layer: logika presensi (absen) per pertemuan.
 */
class AttendanceService
{
    use LogsActivity;

    public function __construct(private ProgressService $progress)
    {
    }

    /** Mahasiswa menekan tombol "Hadir" saat sesi presensi dibuka dosen. */
    public function markPresent(User $user, AttendanceSession $session): Attendance
    {
        $session->loadMissing('course');
        $this->progress->assertEnrolled($user, $session->course); // NotEnrolledException

        if (! $session->is_open) {
            throw new AttendanceClosedException();
        }

        $existing = Attendance::where('attendance_session_id', $session->id)->where('user_id', $user->id)->first();
        if ($existing && $existing->status !== 'alpa') {
            throw new AttendanceClosedException('Presensi Anda untuk pertemuan ini sudah tercatat ('.$existing->status.').');
        }

        $this->logActivity('Presensi hadir', ['user' => $user->id, 'session' => $session->id]);

        return Attendance::updateOrCreate(
            ['attendance_session_id' => $session->id, 'user_id' => $user->id],
            ['status' => 'hadir', 'recorded_at' => now()],
        );
    }

    /**
     * Dosen mengisi/mengubah status seluruh peserta sekaligus.
     *
     * @param  array<int,string>  $statuses  [user_id => status]
     * @param  array<int,?string>  $notes  [user_id => catatan]
     */
    public function bulkUpdate(AttendanceSession $session, array $statuses, array $notes = []): int
    {
        $studentIds = $session->course->students()->pluck('users.id')->all();
        $count = 0;

        foreach ($statuses as $userId => $status) {
            if (! in_array((int) $userId, $studentIds, true) || ! array_key_exists($status, Attendance::STATUSES)) {
                continue;
            }
            Attendance::updateOrCreate(
                ['attendance_session_id' => $session->id, 'user_id' => (int) $userId],
                ['status' => $status, 'note' => $notes[$userId] ?? null, 'recorded_at' => now()],
            );
            $count++;
        }

        $this->logActivity('Presensi diperbarui dosen', ['session' => $session->id, 'rows' => $count]);

        return $count;
    }

    /** Pertemuan yang sudah berjalan: tanggalnya sudah tiba atau sesi sedang dibuka. */
    public function heldSessions(Course $course): Collection
    {
        return $course->attendanceSessions()
            ->where(fn ($q) => $q->where('is_open', true)->orWhereDate('meeting_date', '<=', today()))
            ->get();
    }

    /** @return array{hadir:int,izin:int,sakit:int,alpa:int,total:int,percent:?float} */
    public function summary(User $user, Course $course): array
    {
        $sessions = $this->heldSessions($course);
        $records = Attendance::where('user_id', $user->id)
            ->whereIn('attendance_session_id', $sessions->pluck('id'))
            ->pluck('status', 'attendance_session_id');

        $out = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0, 'total' => $sessions->count(), 'percent' => null];
        foreach ($sessions as $s) {
            $status = $records[$s->id] ?? 'alpa'; // belum presensi dihitung alpa
            $out[$status]++;
        }
        if ($out['total'] > 0) {
            $out['percent'] = round($out['hadir'] / $out['total'] * 100, 1);
        }

        return $out;
    }

    public function percentage(User $user, Course $course): ?float
    {
        return $this->summary($user, $course)['percent'];
    }

    /** Matriks rekap: [user_id => [session_id => Attendance]] untuk tabel dosen. */
    public function matrix(Course $course): array
    {
        $records = Attendance::whereIn('attendance_session_id', $course->attendanceSessions()->pluck('id'))->get();

        $out = [];
        foreach ($records as $r) {
            $out[$r->user_id][$r->attendance_session_id] = $r;
        }

        return $out;
    }
}
