<?php

namespace Tests\Feature;

use App\Exceptions\ExamNotAvailableException;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use App\Services\AttendanceService;
use App\Services\EnrollmentService;
use App\Services\ProgressService;
use App\Services\ReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceAndExamTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $student;
    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->student = User::factory()->create(['role' => 'user', 'npm' => '999']);
        $this->course = Course::create([
            'category_id' => Category::create(['name' => 'Pemrograman'])->id, 'instructor_id' => $this->admin->id,
            'code' => 'PBO101', 'title' => 'PBO', 'is_published' => true,
        ]);
        app(EnrollmentService::class)->enroll($this->student, $this->course);
    }

    private function makeSession(bool $open = true, int $no = 1): AttendanceSession
    {
        return $this->course->attendanceSessions()->create([
            'meeting_number' => $no, 'title' => 'Pertemuan '.$no, 'meeting_date' => today(), 'is_open' => $open,
        ]);
    }

    public function test_admin_can_create_open_and_close_session(): void
    {
        $this->actingAs($this->admin)->post(route('attendance.store', $this->course), [
            'meeting_number' => 1, 'title' => 'Pengenalan', 'meeting_date' => today()->toDateString(),
        ])->assertRedirect();
        $s = AttendanceSession::first();
        $this->assertFalse($s->is_open);

        $this->actingAs($this->admin)->post(route('attendance.toggle', [$this->course, $s]))->assertRedirect();
        $this->assertTrue($s->fresh()->is_open);
    }

    public function test_duplicate_meeting_number_is_rejected(): void
    {
        $this->makeSession(false, 1);
        $this->actingAs($this->admin)->post(route('attendance.store', $this->course), [
            'meeting_number' => 1, 'title' => 'Dobel', 'meeting_date' => today()->toDateString(),
        ])->assertSessionHasErrors('meeting_number');
    }

    public function test_student_can_mark_present_once_when_open(): void
    {
        $s = $this->makeSession(true);

        $this->actingAs($this->student)->post(route('attendance.present', [$this->course, $s]))->assertSessionHas('success');
        $this->assertDatabaseHas('attendances', ['user_id' => $this->student->id, 'attendance_session_id' => $s->id, 'status' => 'hadir']);

        $this->actingAs($this->student)->post(route('attendance.present', [$this->course, $s]))->assertSessionHas('error');
        $this->assertSame(1, Attendance::count());
    }

    public function test_student_cannot_mark_present_when_closed_or_not_enrolled(): void
    {
        $closed = $this->makeSession(false);
        $this->actingAs($this->student)->post(route('attendance.present', [$this->course, $closed]))->assertSessionHas('error');
        $this->assertSame(0, Attendance::count());

        $other = User::factory()->create(['role' => 'user']);
        $open = $this->makeSession(true, 2);
        $this->actingAs($other)->post(route('attendance.present', [$this->course, $open]))->assertSessionHas('error');
        $this->assertSame(0, Attendance::count());
    }

    public function test_student_cannot_use_admin_attendance_routes(): void
    {
        $s = $this->makeSession(true);
        $this->actingAs($this->student)->post(route('attendance.toggle', [$this->course, $s]))->assertForbidden();
        $this->actingAs($this->student)->get(route('attendance.show', [$this->course, $s]))->assertForbidden();
    }

    public function test_admin_bulk_update_and_percentage(): void
    {
        $s1 = $this->makeSession(false, 1);
        $s2 = $this->makeSession(false, 2);

        $this->actingAs($this->admin)->put(route('attendance.update', [$this->course, $s1]), [
            'status' => [$this->student->id => 'hadir'], 'note' => [$this->student->id => ''],
        ])->assertSessionHas('success');
        $this->actingAs($this->admin)->put(route('attendance.update', [$this->course, $s2]), [
            'status' => [$this->student->id => 'sakit'], 'note' => [$this->student->id => 'demam'],
        ]);

        $summary = app(AttendanceService::class)->summary($this->student, $this->course);
        $this->assertSame(1, $summary['hadir']);
        $this->assertSame(1, $summary['sakit']);
        $this->assertSame(50.0, $summary['percent']);
    }

    public function test_attendance_pages_render_for_both_roles(): void
    {
        $s = $this->makeSession(true);
        $this->actingAs($this->admin)->get(route('attendance.index', $this->course))->assertOk()->assertSee('Rekap kehadiran');
        $this->actingAs($this->admin)->get(route('attendance.show', [$this->course, $s]))->assertOk()->assertSee('Simpan presensi');
        $this->actingAs($this->student)->get(route('attendance.index', $this->course))->assertOk()->assertSee('Presensi saya');
        $this->actingAs($this->student)->get(route('courses.show', $this->course))->assertOk()->assertDontSee('sertifikat');
    }

    public function test_certificate_route_is_gone(): void
    {
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('courses.certificate'));
    }

    // ---------------- UTS / UAS ----------------

    private function exam(string $type, ?string $opens, ?string $closes, ?int $max = null)
    {
        $m = $this->course->modules()->create([
            'title' => strtoupper($type), 'type' => 'quiz', 'position' => 1, 'passing_score' => 70,
            'exam_type' => $type, 'opens_at' => $opens, 'closes_at' => $closes, 'max_attempts' => $max,
        ]);
        $q = $m->questions()->create(['question' => '?', 'option_a' => 'a', 'option_b' => 'b', 'option_c' => 'c', 'option_d' => 'd', 'correct_option' => 'a', 'points' => 1]);

        return [$m, $q];
    }

    public function test_admin_can_create_uts_with_default_single_attempt(): void
    {
        $this->actingAs($this->admin)->post(route('modules.store', $this->course), [
            'title' => 'UTS PBO', 'type' => 'quiz', 'position' => 1, 'passing_score' => 70,
            'exam_type' => 'uts', 'opens_at' => now()->subHour()->format('Y-m-d\TH:i'), 'closes_at' => now()->addHour()->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        $this->assertDatabaseHas('course_modules', ['title' => 'UTS PBO', 'exam_type' => 'uts', 'max_attempts' => 1]);
    }

    public function test_exam_before_open_and_after_close_is_blocked(): void
    {
        [$early, $q1] = $this->exam('uts', now()->addDay()->toDateTimeString(), now()->addDays(2)->toDateTimeString());
        $this->actingAs($this->student)->post(route('modules.quiz', [$this->course, $early]), ['answers' => [$q1->id => 'a']])->assertSessionHas('error');
        $this->assertDatabaseMissing('module_completions', ['course_module_id' => $early->id]);

        [$late, $q2] = $this->exam('uas', now()->subDays(3)->toDateTimeString(), now()->subDay()->toDateTimeString());
        $this->expectException(ExamNotAvailableException::class);
        app(ProgressService::class)->submitQuiz($this->student, $late, [$q2->id => 'a']);
    }

    public function test_exam_allows_only_max_attempts_within_window(): void
    {
        [$exam, $q] = $this->exam('uts', now()->subHour()->toDateTimeString(), now()->addHour()->toDateTimeString(), 1);

        $this->actingAs($this->student)->post(route('modules.quiz', [$this->course, $exam]), ['answers' => [$q->id => 'a']])->assertSessionHas('success');
        $this->actingAs($this->student)->post(route('modules.quiz', [$this->course, $exam]), ['answers' => [$q->id => 'a']])->assertSessionHas('error');
        $this->assertSame(1, (int) \App\Models\ModuleCompletion::first()->attempts);
    }

    public function test_exam_pages_and_report_show_uts_uas_scores(): void
    {
        [$uts, $q] = $this->exam('uts', now()->subHour()->toDateTimeString(), now()->addHour()->toDateTimeString());
        app(ProgressService::class)->submitQuiz($this->student, $uts, [$q->id => 'a']);

        $this->actingAs($this->student)->get(route('courses.show', $this->course))->assertOk()->assertSee('Ujian Tengah Semester');
        $this->actingAs($this->student)->get(route('modules.show', [$this->course, $uts]))->assertOk()->assertSee('UTS');
        $this->actingAs($this->student)->get(route('dashboard'))->assertOk()->assertSee('Jadwal UTS');

        $row = app(ReportService::class)->courseRows($this->course)[0];
        $this->assertSame(100.0, $row['uts']);
        $this->assertNull($row['uas']);
        $this->actingAs($this->admin)->get(route('reports.show', $this->course))->assertOk()->assertSee('UTS');
        $this->actingAs($this->admin)->get(route('reports.csv', $this->course))->assertOk();
    }
}
