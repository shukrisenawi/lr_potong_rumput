<?php
namespace Tests\Feature;
use App\Models\{Portfolio,User,Video,WhatsappClick};
use App\Support\{Website,YouTube};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;
class WebsiteTest extends TestCase {
    use RefreshDatabase;
    public function test_guests_cannot_manage_content(): void {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->post('/admin/videos',['title'=>'Unauthorized'])->assertRedirect('/admin/login');
    }
    public function test_only_published_portfolios_are_visible(): void {
        $this->withoutVite();
        Portfolio::create(['title'=>'Projek sebenar','slug'=>'public-project','published'=>true]);
        Portfolio::create(['title'=>'Draf','slug'=>'private-project','published'=>false]);
        $this->get('/')->assertInertia(fn(Assert $page)=>$page->component('Home')->has('portfolios',1)->where('portfolios.0.slug','public-project'));
        $this->get('/portfolio/private-project')->assertNotFound();
        $this->get('/portfolio/public-project')->assertOk();
    }
    public function test_whatsapp_redirect_and_anonymous_click_metric(): void {
        Website::settings()->update(['whatsapp'=>'60123456789']);
        $response=$this->post('/whatsapp',['source'=>'form','name'=>'Contoh','location'=>'Sik']);
        $response->assertRedirect();
        $this->assertStringStartsWith('https://wa.me/60123456789?text=',$response->headers->get('Location'));
        $this->assertStringContainsString('Lokasi: Sik',rawurldecode($response->headers->get('Location')));
        $this->assertDatabaseHas('whatsapp_clicks',['source'=>'form']);
    }
    public function test_admin_can_manage_youtube_videos(): void {
        $admin=User::create(['name'=>'Admin','email'=>'test@example.test','password'=>'safe-test-password']);
        $this->actingAs($admin)->post('/admin/videos',['title'=>'Projek','youtube_url'=>'https://youtube.com/shorts/abcdefghijk','published'=>true,'sort_order'=>0])->assertRedirect('/admin/videos');
        $this->assertDatabaseHas('videos',['title'=>'Projek','youtube_id'=>'abcdefghijk']);
        $this->post('/admin/videos',['title'=>'Tidak sah','youtube_url'=>'https://evil.example/watch?v=abcdefghijk','published'=>true,'sort_order'=>0])->assertSessionHasErrors('youtube_url');
        $this->delete('/admin/videos/'.Video::first()->id)->assertRedirect();
        $this->assertDatabaseCount('videos',0);
    }
    public function test_youtube_url_parsing(): void {
        $this->assertSame('abcdefghijk',YouTube::id('https://youtu.be/abcdefghijk?si=test'));
        $this->assertSame('abcdefghijk',YouTube::id('https://www.youtube.com/watch?v=abcdefghijk'));
        $this->assertNull(YouTube::id('https://youtube.com.evil.example/watch?v=abcdefghijk'));
    }
}
