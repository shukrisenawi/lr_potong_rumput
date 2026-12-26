<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('services')->where('title', 'Kemasan Tepi')->delete();

        DB::table('settings')
            ->where('intro', 'Servis potong rumput, kemasan tepi dan pembersihan kawasan. Hubungi kami untuk anggaran harga.')
            ->update(['intro' => 'Servis potong rumput dan pembersihan kawasan. Hubungi kami untuk anggaran harga.']);
    }

    public function down(): void {}
};
