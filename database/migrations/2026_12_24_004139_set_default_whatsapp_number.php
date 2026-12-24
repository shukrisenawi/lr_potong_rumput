<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')->whereNull('phone')->update(['phone' => '60195168839']);
    }

    public function down(): void
    {
        DB::table('settings')->where('phone', '60195168839')->update(['phone' => null]);
    }
};
