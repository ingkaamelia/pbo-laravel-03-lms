<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use App\Services\AssignmentService;
use App\Services\EnrollmentService;
use App\Services\ProgressService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LearningFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $student;
    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->student = User::factory()->create(['role' => 'user', 'npm' => '123']);
        $category = Category::create(['name' => 'Pemrograman']);
        $this->course = Course::create([
            'category_id' => $category->id, 'instructor_id' => $this->admin->id,
            'code' => 'PBO101', 'title' => 'PBO', 'is_published' => true,
        ]);
    }

    public function test_student_can_enroll_but_not_twice(): void
    {
        $this->actingAs($this->student)->post(route('courses.enroll', $this->course))->assertRedirect();
        $this->assertDatabaseHas('enrollments', ['user_id' => $this->student->id, 'course_id' => $this->course->id]);

        $this->actingAs($this->student)->post(route('courses.enroll', $this->course))
            ->assertSessionHas('error'); // AlreadyEnrolledException ditangani

        $this->assertSame(1, $this->course->students()->count());
    }

    public function test_not_enrolled_student_cannot_open_module(): void
    {
        $module = $this->course->modules()->create(['title' => 'V', 'type' => 'video', 'position' => 1, 'video_url' => 'https://youtu.be/dQw4w9WgXcQ', 'duration_minutes' => 5]);

        $this->actingAs($this->student)->get(route('modules.show', [$this->course, $module]))
            ->assertRedirect(route('courses.show', $this->course))
            ->assertSessionHas('error');
    }

    public function test_video_and_quiz_progress_reaches_100_percent(): void
    {
        app(EnrollmentService::class)->enroll($this->student, $this->course);
        $video = $this->course->modules()->create(['title' => 'V', 'type' => 'video', 'position' => 1, 'video_url' => 'https://youtu.be/dQw4w9WgXcQ', 'duration_minutes' => 5]);
        $quiz = $this->course->modules()->create(['title' => 'Q', 'type' => 'quiz', 'position' => 2, 'passing_score' => 70]);
        $q = $quiz->questions()->create(['question' => '?', 'option_a' => 'a', 'option_b' => 'b', 'option_c' => 'c', 'option_d' => 'd', 'correct_option' => 'a', 'points' => 1]);

        $progress = app(ProgressService::class);
        $this->assertSame(0.0, $progress->percentage($this->student, $this->course));

        $progress->completeVideo($this->student, $video);
        $this->assertSame(50.0, $progress->percentage($this->student, $this->course));

        $fail = $progress->submitQuiz($this->student, $quiz, [$q->id => 'b']);
        $this->assertFalse($fail->isPassed());
        $this->assertSame(50.0, $progress->percentage($this->student, $this->course));

        $pass = $progress->submitQuiz($this->student, $quiz, [$q->id => 'a']);
        $this->assertTrue($pass->isPassed());
        $this->assertSame(100.0, $progress->percentage($this->student, $this->course));
    }

    public function test_late_submission_gets_penalty_when_graded(): void
    {
        app(EnrollmentService::class)->enroll($this->student, $this->course);
        $assignment = Assignment::create([
            'course_id' => $this->course->id, 'title' => 'T1', 'due_at' => now()->subDay(),
            'max_score' => 100, 'late_penalty_percent' => 10,
        ]);

        $service = app(AssignmentService::class);
        $submission = $service->submit($this->student, $assignment, ['content' => 'jawaban']);
        $this->assertTrue($submission->is_late);

        $result = $service->grade($submission, 80, 'ok');
        $this->assertSame(72.0, $result->getScore()->getValue());
        $this->assertDatabaseHas('submissions', ['id' => $submission->id, 'raw_score' => 80, 'score' => 72]);
    }

    public function test_graded_submission_is_locked(): void
    {
        app(EnrollmentService::class)->enroll($this->student, $this->course);
        $assignment = Assignment::create([
            'course_id' => $this->course->id, 'title' => 'T1', 'due_at' => now()->addDay(),
            'max_score' => 100, 'late_penalty_percent' => 10,
        ]);
        $service = app(AssignmentService::class);
        $submission = $service->submit($this->student, $assignment, ['content' => 'a']);
        $service->grade($submission, 90);

        $this->expectException(\App\Exceptions\SubmissionLockedException::class);
        $service->submit($this->student, $assignment, ['content' => 'b']);
    }

    public function test_admin_can_create_course_via_form(): void
    {
        $this->actingAs($this->admin)->post(route('courses.store'), [
            'category_id' => Category::first()->id, 'code' => 'BD1', 'title' => 'Basis Data', 'is_published' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('courses', ['code' => 'BD1']);
    }

    public function test_course_search_filter(): void
    {
        Course::create(['category_id' => Category::first()->id, 'instructor_id' => $this->admin->id, 'code' => 'XYZ9', 'title' => 'Jaringan Komputer', 'is_published' => true]);

        $this->actingAs($this->student)->get(route('courses.index', ['q' => 'Jaringan']))
            ->assertOk()->assertSee('Jaringan Komputer')->assertDontSee('PBO101');
    }
}
