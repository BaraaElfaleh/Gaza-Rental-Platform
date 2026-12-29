<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CityAddressTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin'])->save();

        return $user;
    }

    public function test_admin_can_manage_cities_and_areas(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/cities', ['city_name' => 'Gaza', 'code' => 'GZ'])->assertRedirect('/admin/cities');
        $city = City::firstOrFail();
        $this->put("/admin/cities/{$city->id}", ['city_name' => 'Gaza City', 'code' => 'GZ'])->assertSessionHasNoErrors();
        $this->post('/admin/addresses', ['city_id' => $city->id, 'district' => 'Rimal', 'street' => 'Main'])->assertRedirect('/admin/addresses');

        foreach (['/admin/cities', '/admin/cities/create', "/admin/cities/{$city->id}/edit", '/admin/addresses', '/admin/addresses/create'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/admin/cities')->assertSee('Gaza City')->assertSee('/admin/users');

        // A city that still has areas is kept
        $this->delete("/admin/cities/{$city->id}");
        $this->assertModelExists($city);
    }

    public function test_tenant_cannot_manage_cities(): void
    {
        $this->actingAs(User::factory()->create()->refresh())
            ->post('/admin/cities', ['city_name' => 'X', 'code' => 'X'])
            ->assertForbidden();
    }
}
