<?php
namespace App\Support;
use App\Models\Setting;
use App\Models\Portfolio;
use Illuminate\Support\Facades\Storage;
class Website {
    public static function settings(): Setting {
        return Setting::first() ?? Setting::create([
            'business_name'=>'Laman Rapi','mow'=>50,'trim'=>30,'clear'=>80,
            'tagline'=>'Rumput kemas, hati pun lapang.',
            'intro'=>'Servis potong rumput dan pembersihan kawasan sekitar Sik, Kedah. Hubungi kami untuk anggaran harga berdasarkan lokasi dan keadaan kawasan.',
        ]);
    }
    public static function url(?string $path): ?string {return $path ? Storage::disk('public')->url($path) : null;}
    public static function settingData(Setting $setting): array {
        return array_merge($setting->toArray(),['hero_url'=>self::url($setting->hero_image) ?? '/fs250.webp','logo_url'=>self::url($setting->logo)]);
    }
    public static function portfolio(Portfolio $p): array {
        return array_merge($p->toArray(),[
            'before_url'=>self::url($p->before_image),
            'after_url'=>self::url($p->after_image),
            'gallery'=>$p->images->map(fn($i)=>['id'=>$i->id,'url'=>route('portfolio.media',$i->id),'is_video'=>(bool)$i->is_video])->values(),
        ]);
    }
}
