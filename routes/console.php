<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

Artisan::command('laman:admin', function (): void {
    $password = Str::random(20);
    User::updateOrCreate(['email' => 'admin@laman.local'], ['name' => 'Admin', 'password' => $password]);
    $this->info($password);
})->purpose('Jana kata laluan baharu untuk admin');
