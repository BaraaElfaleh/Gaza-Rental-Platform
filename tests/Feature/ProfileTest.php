<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_updates_profile_and_password(): void
    {
        $user = User::factory()->create()->refresh();
        $this->actingAs($user);

        $this->get('/tenant/profile')->assertOk();
        $this->put('/profile', ['name' => 'New', 'role' => 'admin'])->assertSessionHasNoErrors();
        $this->put('/profile/password', ['current_password' => 'password', 'password' => 'newpass123', 'password_confirmation' => 'newpass123'])->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('New', $user->name);
        $this->assertSame('tenant', $user->role);
        $this->assertTrue(Hash::check('newpass123', $user->password));
    }

    public function test_dashboard_loads_for_admin(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)->get('/admin')->assertOk();
    }
}
