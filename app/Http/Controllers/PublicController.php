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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class PublicController
{
    public function home()
    {
        return Inertia::render('Home', [
            'settings' => Website::settingData(Website::settings()),
            'services' => Service::where('published', true)->orderBy('sort_order')->orderBy('id')->get()->map(fn ($service) => array_merge($service->toArray(), ['image_url' => Website::url($service->image)])),
            'portfolios' => Portfolio::where('published', true)->with(['images', 'service'])->orderByDesc('featured')->latest()->get()->map(fn ($p) => Website::portfolio($p)),
            'videos' => Video::where('published', true)->orderBy('sort_order')->latest()->get(),
            'areas' => ServiceArea::where('published', true)->orderBy('sort_order')->get(),
            'testimonials' => Testimonial::where('published', true)->latest()->get(),
        ]);
    }

    public function media(Request $r, int $id)
    {
        $image = PortfolioImage::findOrFail($id);
        abort_unless($r->user() || Portfolio::whereKey($image->portfolio_id)->where('published', true)->exists(), 404);
        $disk = Storage::disk($image->disk === 'local' ? 'local' : 'public');
        abort_unless($disk->exists($image->path), 404);

        return response()->file($disk->path($image->path), ['X-Content-Type-Options' => 'nosniff']);
    }

    public function portfolio(string $slug)
    {
        $p = Portfolio::where('slug', $slug)->where('published', true)->with(['images', 'service'])->firstOrFail();

        return Inertia::render('Portfolio', ['settings' => Website::settingData(Website::settings()), 'portfolio' => Website::portfolio($p)]);
    }

    public function whatsapp(Request $r)
    {
        $data = $r->validate(['name' => 'nullable|string|max:100', 'location' => 'nullable|string|max:200', 'service' => 'nullable|string|max:150', 'size' => 'nullable|string|max:80', 'date' => 'nullable|date_format:Y-m-d', 'source' => 'required|in:header,hero,floating,form,portfolio']);
        $number = Website::settings()->whatsapp;
        if (! $number || ! preg_match('/^60[1-9][0-9]{7,10}$/D', $number)) {
            return back()->with('error', 'Nombor WhatsApp belum ditetapkan.');
        }
        $text = 'Assalamualaikum, saya berminat dengan servis potong rumput.';
        foreach (['name' => 'Nama', 'location' => 'Lokasi', 'service' => 'Jenis servis', 'size' => 'Keluasan', 'date' => 'Tarikh pilihan'] as $key => $label) {
            if (! empty($data[$key])) {
                $text .= "\n".$label.': '.$data[$key];
            }
        }
        $text .= "\nBoleh berikan anggaran harga?";
        WhatsappClick::create(['source' => $data['source']]);
        $destination = 'https://wa.me/'.$number.'?text='.rawurlencode($text);

        return $r->header('X-Inertia') ? Inertia::location($destination) : redirect()->away($destination);
    }

    public function sitemap()
    {
        $urls = [url('/')];
        foreach (Portfolio::where('published', true)->pluck('slug') as $slug) {
            $urls[] = route('portfolio.show', $slug);
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $url) {
            $xml .= '<url><loc>'.htmlspecialchars($url, ENT_XML1, 'UTF-8').'</loc></url>';
        }

        return response($xml.'</urlset>', 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        return response("User-agent: *\nDisallow: /admin\nSitemap: ".url('/sitemap.xml')."\n",200,['Content-Type' => 'text/plain']);
    }
}
