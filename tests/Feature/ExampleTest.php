<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_whatsapp_uses_an_editable_default_without_an_enquiry_form(): void
    {
        $this->get('/')->assertSee('mobile-chat')->assertSee('wa.me/60195168839')->assertDontSee('<form', false);
        $this->post('/harga')->assertNotFound();
        $this->actingAs(User::factory()->create())
            ->post('/admin/settings', ['phone' => '+60123456789', 'mow' => 50, 'trim' => 30, 'clear' => 80])
            ->assertSessionHasNoErrors();
        $this->get('/')->assertSeeInOrder(['mobile-chat', 'https://wa.me/60123456789?text=', 'WhatsApp Kami']);
    }

    public function test_admin_controls_prices_and_gallery(): void
    {
        Storage::fake('local');
        $this->post('/admin/settings')->assertRedirect('/admin');
        $this->post('/admin/upload')->assertRedirect('/admin');
        $this->actingAs(User::factory()->create());
        $this->post('/admin/settings', ['phone' => '0123456789', 'mow' => 77, 'trim' => 35, 'clear' => 90])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('wa.me/60123456789')->assertSee('RM77');
        $this->post('/admin/upload', ['caption' => 'Invalid', 'file' => UploadedFile::fake()->create('x.php', 1, 'text/plain')])->assertSessionHasErrors('file');
        foreach (['image/jpeg', 'video/mp4'] as $id => $type) {
            $this->post('/admin/upload', ['caption' => 'Laman', 'file' => UploadedFile::fake()->create('test', 10, $type)])->assertSessionHasNoErrors();
            $this->get('/media/'.($id + 1))->assertOk();
            $this->delete('/admin/works/'.($id + 1))->assertRedirect();
        }
        $this->assertDatabaseCount('works', 0);
    }

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
