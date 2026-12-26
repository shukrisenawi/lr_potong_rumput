<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\ServiceArea;
use App\Support\Website;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        Website::settings();
        $items = [
          ['Potong rumput rumah','Halaman rumah, tepi pagar dan kawasan kediaman.'],
          ['Potong rumput kebun','Pembersihan rumput dan kawasan kebun yang boleh diakses.'],
          ['Potong lalang dan semak','Penilaian dahulu mengikut ketebalan dan keadaan kawasan.'],
          ['Bersih tanah kosong','Kerja mengemas kawasan lapang dan lot kosong.'],
          ['Servis premis dan surau','Penyelenggaraan kawasan premis, surau atau masjid.'],
          ['Servis berkala','Atur jadual penyelenggaraan mengikut keperluan.'],
        ];
        foreach ($items as $i=>$item) Service::firstOrCreate(['title'=>$item[0]],['description'=>$item[1],'sort_order'=>$i,'published'=>true]);
        ServiceArea::firstOrCreate(['name'=>'Sik, Kedah'],['published'=>true,'sort_order'=>0]);
    }
}
