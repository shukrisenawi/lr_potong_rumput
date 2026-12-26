# Laman Rapi — servis potong rumput

Laravel 13, Inertia.js 2, Vue 3, Tailwind CSS 4 dan MySQL/SQLite. Laman mobile-first dengan portfolio sebelum/selepas, galeri, YouTube/Shorts, borang WhatsApp, servis dan harga, kawasan liputan, testimoni dan admin. Statistik WhatsApp merekod sumber klik sahaja, bukan nama atau lokasi pelanggan.

## Pemasangan baru

Keperluan: PHP 8.3+, Composer 2, Node.js 22.12+ (atau 24), npm dan sambungan PDO untuk pangkalan data. Aktifkan extension Laravel standard seperti mbstring, XML, cURL dan fileinfo.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan app:create-admin
npm ci
npm run build
php artisan serve
```

Buka http://localhost:8000 dan http://localhost:8000/admin. Akaun admin baru diwujudkan secara interaktif; tiada kata laluan lalai. Untuk MySQL, tetapkan DB_CONNECTION=mysql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME dan DB_PASSWORD dalam fail .env, kemudian migrate.

## Naik taraf daripada versi lama

**Sandarkan pangkalan data, fail .env dan keseluruhan folder storage dahulu.** Jangan jalankan migrate:fresh pada database produksi.

```bash
git pull origin main
composer install
php artisan optimize:clear
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
npm ci
npm run build
php artisan optimize
```

Kekalkan APP_KEY dan konfigurasi .env asal. Migrasi baru memindahkan nombor WhatsApp, harga servis, projek, pautan YouTube dan metadata gambar/video lama ke struktur baru; jadual asal tidak dipadam dan fail media lama dibaca daripada storage/app/private. Admin lama masih boleh log masuk menggunakan e-mel dan kata laluan lama. Jika belum ada akaun, jalankan app:create-admin. Semak hasil migrasi dan tetapan sebelum meyakinkan website produksi. Gambar hero asal dikekalkan; boleh diganti di Tetapan.

## Admin

- /admin — dashboard dan statistik klik 30 hari.
- Portfolio — tambah gambar sebelum/selepas, sehingga 10 gambar tambahan setiap muat naik dan pautan YouTube.
- Servis — nama, penerangan, harga bermula pilihan dan susunan.
- Video — video YouTube dan Shorts.
- Kawasan servis, testimoni dan tetapan penjenamaan/SEO.

## Produksi

Tetapkan APP_ENV=production, APP_DEBUG=false dan APP_URL=https://domain-anda. Web root mesti folder public, bukan akar repository. Pastikan storage dan bootstrap/cache boleh ditulis oleh PHP. Untuk gambar 8 MB setiap fail, laraskan upload_max_filesize dan post_max_size mengikut had keseluruhan muat naik. Jangan commit .env, database, vendor, node_modules atau fail upload. Simpan composer.lock yang terhasil selepas Composer menyelesaikan versi dependensi baharu.

## Ujian

```bash
vendor/bin/phpunit
npm run build
```

Feature tests meliputi akses admin, keterlihatan draf portfolio, click-to-WhatsApp, CRUD video dan parser pautan YouTube.
