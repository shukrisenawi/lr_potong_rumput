<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_project_with_multiple_files_can_be_edited_and_removed(): void
    {
        Storage::fake('local');
        $this->actingAs(User::factory()->create());
        $this->get('/admin?new=1')->assertOk();
        $this->post('/admin/upload', ['caption' => 'Rumah teres', 'location' => 'Kedah', 'media' => [
            UploadedFile::fake()->create('garden.jpg', 20, 'image/jpeg'),
            UploadedFile::fake()->create('garden.mp4', 20, 'video/mp4'),
        ], 'youtube' => 'https://youtube.com/shorts/abcdefghijk?si=1'])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('works', 2);
        $this->get('/')->assertSee('Kedah')->assertSee('watch?v=abcdefghijk')->assertSee('3 media');
        $this->get('/admin?edit=1')->assertOk()->assertSee('Rumah teres');
        $this->post('/admin/upload/1', ['caption' => 'Baru', 'discard' => [1]])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('works', 1);
        $this->post('/admin/upload/1', ['caption' => 'Kosong', 'discard' => [2]])->assertSessionHasErrors('media');
        $this->get('/')->assertSee('Baru')->assertDontSee('Kosong');
        $this->delete('/admin/works/1')->assertRedirect('/admin');
        $this->assertDatabaseCount('projects', 0);
        $this->assertEmpty(Storage::disk('local')->allFiles());
    }

    public function test_youtube_only_and_invalid_links(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/admin/upload', ['caption' => 'Ujian', 'youtube' => 'https://youtube.com.example.org/watch?v=abcdefghijk'])->assertSessionHasErrors('youtube');
        $this->post('/admin/upload', ['caption' => 'Ujian', 'youtube' => 'https://youtu.be/abcdefghijk'])->assertSessionHasNoErrors();
        $this->get('/')->assertSee('Tonton di YouTube');
    }
}
