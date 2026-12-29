<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function data(string $role): array
    {
        return [
            'name' => 'Test', 'email' => 'new@example.com', 'role' => $role,
            'password' => 'password123', 'password_confirmation' => 'password123',
        ];
    }

    public function test_tenant_can_register(): void
    {
        $this->post('/register', $this->data('tenant'))->assertRedirect('/tenant');
        $this->assertAuthenticated();
    }

    public function test_nobody_can_register_as_admin(): void
    {
        $this->post('/register', $this->data('admin'))->assertSessionHasErrors('role');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_user_can_log_in_and_out(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/tenant');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_pages_are_protected(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs(User::factory()->create()->refresh())->get('/admin')->assertForbidden();
    }
}
