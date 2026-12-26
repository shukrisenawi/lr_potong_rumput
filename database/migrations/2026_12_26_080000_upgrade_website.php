<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
return new class extends Migration {
    public function up(): void {
        Schema::create('services',function(Blueprint $t){
            $t->id(); $t->string('title'); $t->text('description')->nullable(); $t->unsignedInteger('starting_price')->nullable(); $t->unsignedInteger('sort_order')->default(0); $t->boolean('published')->default(true); $t->timestamps();
        });
        Schema::create('portfolios',function(Blueprint $t){
            $t->id(); $t->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title'); $t->string('slug')->unique(); $t->string('location')->nullable(); $t->date('work_date')->nullable(); $t->text('description')->nullable();
            $t->string('before_image')->nullable(); $t->string('after_image')->nullable(); $t->string('youtube_id',11)->nullable(); $t->boolean('published')->default(false); $t->boolean('featured')->default(false); $t->timestamps();
        });
        Schema::create('portfolio_images',function(Blueprint $t){
            $t->id(); $t->foreignId('portfolio_id')->constrained()->cascadeOnDelete(); $t->string('path'); $t->string('disk')->default('public'); $t->boolean('is_video')->default(false); $t->timestamps();
        });
        Schema::create('videos',function(Blueprint $t){
            $t->id(); $t->string('title'); $t->string('youtube_id',11); $t->text('description')->nullable(); $t->boolean('published')->default(false); $t->unsignedInteger('sort_order')->default(0); $t->timestamps();
        });
        Schema::create('service_areas',function(Blueprint $t){
            $t->id(); $t->string('name'); $t->unsignedInteger('sort_order')->default(0); $t->boolean('published')->default(true); $t->timestamps();
        });
        Schema::create('testimonials',function(Blueprint $t){
            $t->id(); $t->string('name'); $t->string('location')->nullable(); $t->text('quote'); $t->boolean('published')->default(false); $t->timestamps();
        });
        Schema::table('settings',function(Blueprint $t){
            $t->string('business_name')->default('Laman Rapi'); $t->string('whatsapp')->nullable(); $t->string('tagline')->default('Rumput kemas, hati pun lapang.');
            $t->text('intro')->nullable(); $t->string('hero_image')->nullable(); $t->string('logo')->nullable(); $t->string('facebook_url')->nullable(); $t->string('instagram_url')->nullable(); $t->string('youtube_url')->nullable(); $t->string('seo_title')->nullable(); $t->text('seo_description')->nullable(); $t->timestamps();
        });
        DB::table('settings')->update(['whatsapp'=>DB::raw('phone'), 'intro'=>'Servis potong rumput, kemasan tepi dan pembersihan kawasan. Hubungi kami untuk anggaran harga.']);
        $settings = DB::table('settings')->first();
        foreach (['mow'=>'Potong Rumput','trim'=>'Kemasan Tepi','clear'=>'Pembersihan Laman'] as $key=>$title) {
            DB::table('services')->insert(['title'=>$title,'starting_price'=>$settings?->$key,'published'=>true,'created_at'=>now(),'updated_at'=>now()]);
        }
        foreach (DB::table('projects')->orderBy('id')->cursor() as $project) {
            $id = DB::table('portfolios')->insertGetId([
                'title'=>$project->caption,'slug'=>(Str::slug($project->caption) ?: 'projek').'-lama-'.$project->id,
                'location'=>$project->location,'description'=>$project->description,'youtube_id'=>$project->youtube,
                'published'=>true,'created_at'=>now(),'updated_at'=>now(),
            ]);
            foreach (DB::table('works')->where('project_id',$project->id)->get() as $work) {
                DB::table('portfolio_images')->insert(['portfolio_id'=>$id,'path'=>$work->path,'disk'=>'local','is_video'=>(bool)$work->video,'created_at'=>now(),'updated_at'=>now()]);
            }
        }
        Schema::create('whatsapp_clicks',function(Blueprint $t){
            $t->id(); $t->string('source',32); $t->timestamps(); $t->index('created_at');
        });
    }
    public function down(): void {
        foreach(['whatsapp_clicks','testimonials','service_areas','videos','portfolio_images','portfolios','services'] as $table) Schema::dropIfExists($table);
        Schema::table('settings',fn(Blueprint $t)=>$t->dropColumn(['business_name','whatsapp','tagline','intro','hero_image','logo','facebook_url','instagram_url','youtube_url','seo_title','seo_description','created_at','updated_at']));
    }
};
