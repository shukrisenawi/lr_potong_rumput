<?php

use App\Http\Controllers\LawnController;
use Illuminate\Support\Facades\Route;

Route::controller(LawnController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::get('/media/{id}', 'media')->whereNumber('id')->name('media');
    Route::post('/harga', 'enquire')->middleware('throttle:5,1')->name('enquire');
    Route::get('/admin', 'admin')->name('login');
    Route::post('/admin', 'login')->middleware('throttle:5,1');
    Route::middleware('auth')->prefix('admin')->group(function (): void {
        Route::post('/settings', 'save')->name('save');
        Route::post('/upload', 'upload')->name('upload');
        Route::delete('/works/{id}', 'remove')->name('remove');
        Route::delete('/enquiries/{id}', 'dismiss')->name('dismiss');
        Route::post('/logout', 'logout')->name('logout');
    });
});
