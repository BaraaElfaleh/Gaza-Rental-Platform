<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role = 'tenant'): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function data(string $role, int $active): array
    {
        return ['name' => 'New name', 'role' => $role, 'is_active' => $active];
    }

    public function test_admin_can_change_role_and_disable_a_user(): void
    {
        $user = $this->user();
        $this->actingAs($this->user('admin'));

        $this->get('/admin/users')->assertOk()->assertSee($user->email);
        $this->get("/admin/users/{$user->id}/edit")->assertOk();
        $this->put("/admin/users/{$user->id}", $this->data('landlord', 0))->assertRedirect('/admin/users');

        $this->assertSame('landlord', $user->fresh()->role);
        $this->assertFalse($user->fresh()->is_active);
    }

    public function test_admin_cannot_disable_himself(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->put("/admin/users/{$admin->id}", $this->data('admin', 0))->assertSessionHasErrors('role');
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_disabled_user_cannot_log_in_or_keep_a_session(): void
    {
        $user = $this->user();
        $user->forceFill(['is_active' => false])->save();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($user)->get('/tenant')->assertRedirect('/login');
        $this->assertGuest();
    }
}
