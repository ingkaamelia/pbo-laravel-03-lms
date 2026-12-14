<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use App\Services\EnrollmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $student;
    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->student = User::factory()->create(['role' => 'user']);
        $this->course = Course::create([
            'category_id' => Category::create(['name' => 'Pemrograman'])->id,
            'instructor_id' => $this->admin->id,
            'code' => 'PBO101', 'title' => 'PBO', 'is_published' => true,
        ]);
    }

    public function test_admin_can_post_announcement(): void
    {
        $this->actingAs($this->admin)
            ->post(route('announcements.store', $this->course), ['title' => 'Libur', 'body' => 'Kelas diliburkan.'])
            ->assertRedirect();

        $this->assertDatabaseHas('announcements', ['course_id' => $this->course->id, 'title' => 'Libur']);
    }

    public function test_student_cannot_post_announcement(): void
    {
        $this->actingAs($this->student)
            ->post(route('announcements.store', $this->course), ['title' => 'X', 'body' => 'Y'])
            ->assertForbidden();
    }

    public function test_enrolled_student_sees_announcement(): void
    {
        app(EnrollmentService::class)->enroll($this->student, $this->course);
        $this->course->announcements()->create(['user_id' => $this->admin->id, 'title' => 'Ujian Akhir', 'body' => 'Senin depan.']);

        $this->actingAs($this->student)->get(route('courses.show', $this->course))
            ->assertOk()->assertSee('Ujian Akhir');
    }

    public function test_announcement_requires_title_and_body(): void
    {
        $this->actingAs($this->admin)
            ->post(route('announcements.store', $this->course), ['title' => '', 'body' => ''])
            ->assertSessionHasErrors(['title', 'body']);
    }
}
