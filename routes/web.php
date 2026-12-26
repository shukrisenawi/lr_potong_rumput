<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{PublicController,AdminController,AuthController};
Route::get('/', [PublicController::class,'home'])->name('home');
Route::get('/portfolio-media/{id}', [PublicController::class,'media'])->whereNumber('id')->name('portfolio.media');
Route::get('/portfolio/{slug}', [PublicController::class,'portfolio'])->name('portfolio.show');
Route::post('/whatsapp', [PublicController::class,'whatsapp'])->middleware('throttle:20,1')->name('whatsapp');
Route::get('/sitemap.xml',[PublicController::class,'sitemap']);
Route::get('/robots.txt', [PublicController::class,'robots']);
Route::prefix('admin')->group(function(){
    Route::middleware('guest')->group(function(){
        Route::get('/login',[AuthController::class,'show'])->name('login');
        Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1');
    });
    Route::middleware('auth')->group(function(){
        Route::post('/logout',[AuthController::class,'logout']);
        Route::get('/',[AdminController::class,'dashboard'])->name('admin.dashboard');
        Route::get('/settings',[AdminController::class,'settings']);
        Route::post('/settings',[AdminController::class,'saveSettings']);
        Route::get('/{resource}',[AdminController::class,'index'])->whereIn('resource',['services','portfolios','videos','areas','testimonials']);
        Route::post('/{resource}',[AdminController::class,'store'])->whereIn('resource',['services','portfolios','videos','areas','testimonials']);
        Route::post('/{resource}/{id}',[AdminController::class,'update'])->whereIn('resource',['services','portfolios','videos','areas','testimonials'])->whereNumber('id');
        Route::delete('/{resource}/{id}',[AdminController::class,'destroy'])->whereIn('resource',['services','portfolios','videos','areas','testimonials'])->whereNumber('id');
        Route::delete('/portfolio-images/{id}',[AdminController::class,'destroyImage'])->whereNumber('id');
    });
});
