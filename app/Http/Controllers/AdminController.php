<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\PortfolioImage;
use App\Models\Service;
use App\Models\ServiceArea;
use App\Models\Testimonial;
use App\Models\Video;
use App\Models\WhatsappClick;
use App\Support\Website;
use App\Support\YouTube;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class AdminController
{
    private const MODELS = [
        'services' => Service::class, 'portfolios' => Portfolio::class, 'videos' => Video::class,
        'areas' => ServiceArea::class, 'testimonials' => Testimonial::class,
    ];

    private const IMAGE = 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192';

    private function model(string $resource): string
    {
        return self::MODELS[$resource] ?? abort(404);
    }

    public function dashboard()
    {
        return Inertia::render('Admin/Dashboard', [
            'counts' => ['portfolio' => Portfolio::count(), 'videos' => Video::count(), 'services' => Service::count(), 'clicks' => WhatsappClick::where('created_at', '>=', now()->subDays(30))->count()],
            'recent' => Portfolio::latest()->limit(5)->get(['id', 'title', 'published', 'updated_at']),
            'settings' => Website::settingData(Website::settings()),
        ]);
    }

    public function index(string $resource)
    {
        $class = $this->model($resource);
        $query = $class::query();
        if ($resource === 'services') {
            $query->orderBy('sort_order')->orderBy('id');
        } else {
            $query->latest();
        }
        if ($resource === 'portfolios') {
            $query->with(['images', 'service']);
        }
        $items = $query->paginate(20);
        if ($resource === 'portfolios') {
            $items->through(fn ($p) => Website::portfolio($p));
        }
        if ($resource === 'services') {
            $items->through(fn ($s) => array_merge($s->toArray(), ['image_url' => Website::url($s->image)]));
        }

        return Inertia::render('Admin/Resource', ['resource' => $resource, 'items' => $items, 'services' => Service::orderBy('title')->get(['id', 'title'])]);
    }

    private function rules(string $resource): array
    {
        $publish = ['published' => 'required|boolean'];
        $sort = ['sort_order' => 'required|integer|min:0|max:9999'];

        return match ($resource) {
            'services' => ['title' => 'required|string|max:150', 'description' => 'nullable|string|max:4000', 'starting_price' => 'nullable|integer|min:1|max:999999', 'image' => self::IMAGE, 'remove_image' => 'sometimes|boolean'] + $publish + $sort,
            'areas' => ['name' => 'required|string|max:150'] + $publish + $sort,
            'testimonials' => ['name' => 'required|string|max:100', 'location' => 'nullable|string|max:150', 'quote' => 'required|string|max:3000'] + $publish,
            'videos' => ['title' => 'required|string|max:150', 'description' => 'nullable|string|max:4000', 'youtube_url' => 'required|string|max:1000'] + $publish + $sort,
            'portfolios' => [
                'title' => 'required|string|max:150', 'location' => 'nullable|string|max:200', 'description' => 'nullable|string|max:10000',
                'service_id' => 'nullable|exists:services,id', 'work_date' => 'nullable|date_format:Y-m-d', 'youtube_url' => 'nullable|string|max:1000',
                'before_image' => self::IMAGE, 'after_image' => self::IMAGE, 'gallery' => 'nullable|array|max:10',
                'gallery.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:8192', 'featured' => 'required|boolean',
            ] + $publish,
        };
    }

    public function store(Request $r, string $resource)
    {
        $class = $this->model($resource);

        return $this->save($r, $resource, new $class);
    }

    public function update(Request $r, string $resource, int $id)
    {
        $class = $this->model($resource);

        return $this->save($r, $resource, $class::findOrFail($id));
    }

    private function save(Request $r, string $resource, Model $model)
    {
        $payload = $r->validate($this->rules($resource));
        if (array_key_exists('youtube_url', $payload)) {
            $raw = $payload['youtube_url'];
            $id = YouTube::id($raw);
            if ($raw && ! $id) {
                throw ValidationException::withMessages(['youtube_url' => 'Masukkan pautan YouTube atau Shorts yang sah.']);
            }
            $payload['youtube_id'] = $id;
            unset($payload['youtube_url']);
        }
        $oldFiles = [];
        if ($resource === 'services') {
            unset($payload['image'], $payload['remove_image']);
            if ($r->hasFile('image') || $r->boolean('remove_image')) {
                $oldFiles[] = $model->image;
                $payload['image'] = $r->hasFile('image') ? $r->file('image')->store('services', 'public') : null;
            }
            $model->fill($payload)->save();
            $this->removeFiles($oldFiles);

            return redirect('/admin/services')->with('success', 'Kad servis berjaya disimpan.');
        }
        if ($resource === 'portfolios') {
            unset($payload['gallery']);
            if (! $model->exists) {
                $payload['slug'] = (Str::slug($payload['title']) ?: 'projek').'-'.Str::lower(Str::random(8));
            }
            foreach (['before_image', 'after_image'] as $key) {
                unset($payload[$key]);
                if ($r->hasFile($key)) {
                    $oldFiles[] = $model->$key;
                    $payload[$key] = $r->file($key)->store('portfolio', 'public');
                }
            }
            $model->fill($payload)->save();
            foreach ($r->file('gallery', []) as $image) {
                $model->images()->create(['path' => $image->store('portfolio', 'public')]);
            }
            $this->removeFiles($oldFiles);
        } else {
            $model->fill($payload)->save();
        }

        return redirect('/admin/'.$resource)->with('success', 'Maklumat berjaya disimpan.');
    }

    public function destroy(string $resource, int $id)
    {
        $class = $this->model($resource);
        $record = $class::findOrFail($id);
        $files = [];
        if ($resource === 'portfolios') {
            $files = array_merge([$record->before_image, $record->after_image], $record->images()->where('disk', 'public')->pluck('path')->all());
        }
        if ($resource === 'services') {
            $files = [$record->image];
        }
        $record->delete();
        $this->removeFiles($files);

        return back()->with('success', 'Rekod dipadam.');
    }

    public function destroyImage(int $id)
    {
        $image = PortfolioImage::findOrFail($id);
        $path = $image->disk === 'public' ? $image->path : null;
        $image->delete();
        $this->removeFiles([$path]);

        return back()->with('success', 'Gambar dipadam.');
    }

    private function removeFiles(array $files): void
    {
        foreach (array_filter($files) as $file) {
            Storage::disk('public')->delete($file);
        }
    }

    public function settings()
    {
        return Inertia::render('Admin/Settings', ['settings' => Website::settingData(Website::settings())]);
    }

    public function saveSettings(Request $r)
    {
        $r->merge(['whatsapp' => preg_replace('/[\s()+-]/', '', (string) $r->input('whatsapp')) ?: null]);
        if (str_starts_with((string) $r->whatsapp, '0')) {
            $r->merge(['whatsapp' => '60'.substr($r->whatsapp, 1)]);
        }
        $payload = $r->validate([
            'business_name' => 'required|string|max:100', 'whatsapp' => ['nullable', 'regex:/^60[1-9][0-9]{7,10}$/D'],
            'tagline' => 'required|string|max:160', 'intro' => 'nullable|string|max:1600', 'hero_image' => self::IMAGE, 'logo' => self::IMAGE,
            'facebook_url' => 'nullable|url:http,https|max:255', 'instagram_url' => 'nullable|url:http,https|max:255', 'youtube_url' => 'nullable|url:http,https|max:255',
            'seo_title' => 'nullable|string|max:100', 'seo_description' => 'nullable|string|max:300',
        ]);
        $setting = Website::settings();
        $old = [];
        foreach (['hero_image', 'logo'] as $key) {
            unset($payload[$key]);
            if ($r->hasFile($key)) {
                $old[] = $setting->$key;
                $payload[$key] = $r->file($key)->store('branding', 'public');
            }
        }
        $setting->fill($payload)->save();
        $this->removeFiles($old);

        return back()->with('success','Tetapan berjaya dikemas kini.');
    }
}
