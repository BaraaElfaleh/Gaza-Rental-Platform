<?php

namespace Tests\Feature;

use App\Models\Slider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SliderTest extends TestCase
{
    use RefreshDatabase;

    private function image(): UploadedFile
    {
        return UploadedFile::fake()->create('a.jpg', 100, 'image/jpeg');
    }

    public function test_admin_can_manage_sliders_with_images(): void
    {
        config(['filesystems.uploads' => 'public']);
        Storage::fake('public');
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin);

        $this->post('/admin/sliders', ['title' => 'One', 'image' => $this->image()])->assertRedirect('/admin/sliders');
        $slider = Slider::firstOrFail();
        $old = $slider->image;
        Storage::disk('public')->assertExists($old);
        $this->get('/admin/sliders')->assertOk()->assertSee('One');
        $this->get("/admin/sliders/{$slider->id}/edit")->assertOk();

        $this->put("/admin/sliders/{$slider->id}", ['title' => 'Two', 'image' => $this->image()])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($old);
        $new = $slider->fresh()->image;
        Storage::disk('public')->assertExists($new);

        $this->delete("/admin/sliders/{$slider->id}");
        Storage::disk('public')->assertMissing($new);
        $this->assertDatabaseCount('sliders', 0);
    }

    public function test_non_image_files_are_rejected(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)
            ->post('/admin/sliders', ['title' => 'Bad', 'image' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')])
            ->assertSessionHasErrors('image');
    }
}
