<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->string('caption');
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->string('youtube')->nullable();
        });
        Schema::table('works', function (Blueprint $table): void {
            $table->unsignedBigInteger('project_id')->nullable()->index();
        });
        foreach (DB::table('works')->orderBy('id')->get() as $work) {
            $id = DB::table('projects')->insertGetId(['caption' => $work->caption]);
            DB::table('works')->where('id', $work->id)->update(['project_id' => $id]);
        }
    }

    public function down(): void
    {
        Schema::table('works', function (Blueprint $table): void {
            $table->dropIndex(['project_id']);
            $table->dropColumn('project_id');
        });
        Schema::dropIfExists('projects');
    }
};
