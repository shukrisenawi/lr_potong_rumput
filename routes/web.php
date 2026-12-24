<?php

use App\Http\Controllers\LawnController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::controller(LawnController::class)->group(function (): void {
    Route::get('/', 'home')->name('home');
    Route::get('/media/{id}', 'media')->whereNumber('id')->name('media');
    Route::get('/admin', 'admin')->name('login');
    Route::post('/admin', 'login')->middleware('throttle:5,1');
    Route::middleware('auth')->prefix('admin')->group(function (): void {
        Route::post('/settings', 'save')->name('save');
        Route::delete('/enquiries/{id}', 'dismiss')->name('dismiss');
        Route::post('/logout', 'logout')->name('logout');
    });
});

Route::middleware('auth')->prefix('admin')->controller(PortfolioController::class)->group(function (): void {
    Route::post('/upload/{id?}', 'save')->whereNumber('id')->name('upload');
    Route::delete('/works/{id}', 'remove')->whereNumber('id')->name('remove');
});
