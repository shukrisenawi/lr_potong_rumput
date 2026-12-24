<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t): void {
            $t->id();
            $t->string('phone')->nullable();
            foreach (['mow', 'trim', 'clear'] as $field) {
                $t->unsignedInteger($field);
            }
        });
        DB::table('settings')->insert(['mow' => 50, 'trim' => 30, 'clear' => 80]);
        Schema::create('works', function (Blueprint $t): void {
            $t->id();
            $t->string('path');
            $t->string('caption');
            $t->boolean('video');
        });
        Schema::create('enquiries', function (Blueprint $t): void {
            $t->id();
            $t->string('phone');
            $t->string('area');
            $t->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiries');
        Schema::dropIfExists('works');
        Schema::dropIfExists('settings');
    }
};
