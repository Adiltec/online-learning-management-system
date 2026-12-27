<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, string $email = 'person@example.com'): User
    {
        $user = new User(['name' => 'Person', 'email' => $email, 'password' => 'test-only-pass']);
        $user->role = $role;
        $user->save();

        return $user;
    }

    public function test_login_works_and_wrong_password_fails(): void
    {
        $this->user('admin');
        $this->post('/login', ['email' => 'person@example.com', 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => 'person@example.com', 'password' => 'test-only-pass'])->assertRedirect('/');
        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_disabled_account_cannot_log_in(): void
    {
        $this->user('admin')->forceFill(['active' => false])->save();
        $this->post('/login', ['email' => 'person@example.com', 'password' => 'test-only-pass'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_only_admin_manages_users(): void
    {
        $this->actingAs($this->user('student'))->get('/users')->assertForbidden();
        $admin = $this->user('admin', 'admin@example.com');
        $this->actingAs($admin)->get('/users')->assertOk();
        $this->post('/users', ['name' => 'New', 'email' => 'new@example.com', 'password' => 'test-only-pass', 'role' => 'student'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['email' => 'new@example.com', 'role' => 'student']);
        $this->put("/users/$admin->id", ['role' => 'student', 'active' => 1])->assertSessionHasErrors();
    }
}
