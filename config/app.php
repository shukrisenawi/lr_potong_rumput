<?php
return [
    'name' => env('APP_NAME', 'Laman Rapi'), 'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false), 'url' => env('APP_URL', 'http://localhost'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Kuala_Lumpur'), 'locale' => env('APP_LOCALE', 'ms'),
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'), 'faker_locale' => 'en_US',
    'cipher' => 'AES-256-CBC', 'key' => env('APP_KEY'), 'previous_keys' => [],
    'maintenance' => ['driver' => 'file', 'store' => 'database'],
];
