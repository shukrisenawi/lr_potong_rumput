<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ServiceCardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_change_service_cards(): void
    {
        $this->post('/admin/services', [])->assertRedirect('/admin/login');
        $this->post('/admin/services/1', [])->assertRedirect('/admin/login');
        $this->delete('/admin/services/1')->assertRedirect('/admin/login');
    }

    public function test_admin_can_manage_service_cards_and_images(): void
    {
        $this->withoutVite();
        Storage::fake('public');
        Service::query()->delete();
        $this->actingAs(User::create(['name' => 'Admin', 'email' => 'service@example.test', 'password' => 'test-password']));
        $payload = ['title' => 'Servis ujian', 'description' => 'Potong rumput rumah', 'starting_price' => 65, 'sort_order' => 2, 'published' => true];
        $this->post('/admin/services', $payload + ['image' => UploadedFile::fake()->image('service.jpg')])->assertSessionHasNoErrors();
        $service = Service::firstOrFail();
        Storage::disk('public')->assertExists($service->image);
        $this->get('/')->assertInertia(fn (Assert $page) => $page->has('services', 1)->where('services.0.title', 'Servis ujian')->where('services.0.starting_price', 65)->where('services.0.image_url', Storage::disk('public')->url($service->image)));
        $this->get('/admin/services')->assertInertia(fn (Assert $page) => $page->component('Admin/Resource')->where('items.total', 1));
        $old = $service->image;
        $this->post('/admin/services/'.$service->id, array_replace($payload, ['title' => 'Servis baharu', 'published' => false, 'image' => UploadedFile::fake()->image('new.jpg')]))->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($old);
        $this->get('/')->assertInertia(fn (Assert $page) => $page->has('services', 0));
        $this->post('/admin/services/'.$service->id, $payload + ['remove_image' => true])->assertSessionHasNoErrors();
        $this->assertNull($service->fresh()->image);
        $this->post('/admin/services/'.$service->id, $payload + ['image' => UploadedFile::fake()->create('unsafe.svg', 1, 'image/svg+xml')])->assertSessionHasErrors('image');
        $this->delete('/admin/services/'.$service->id)->assertRedirect();
        $this->assertDatabaseCount('services', 0);
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }
}
