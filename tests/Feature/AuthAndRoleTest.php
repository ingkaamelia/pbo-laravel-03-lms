<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create(['email' => 'a@b.test', 'password' => 'secret123']);

        $this->post('/login', ['email' => 'a@b.test', 'password' => 'secret123'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_wrong_password_fails(): void
    {
        User::factory()->create(['email' => 'a@b.test', 'password' => 'secret123']);
        $this->post('/login', ['email' => 'a@b.test', 'password' => 'salah'])->assertSessionHasErrors('email');
    }

    public function test_student_cannot_open_admin_pages(): void
    {
        $student = User::factory()->create(['role' => 'user']);

        $this->actingAs($student)->get('/categories')->assertForbidden();
        $this->actingAs($student)->get('/courses/create')->assertForbidden();
        $this->actingAs($student)->get('/reports')->assertForbidden();
    }

    public function test_admin_can_open_admin_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/categories')->assertOk();
        $this->actingAs($admin)->get('/reports')->assertOk();
        $this->actingAs($admin)->get('/dashboard')->assertOk();
    }
}
