<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#173c2b">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
    <link rel="shortcut icon" href="/favicon.ico?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    @php
        $props = $page['props'] ?? [];
        $setting = $props['settings'] ?? [];
        $portfolio = $props['portfolio'] ?? null;
        $title = $portfolio ? ($portfolio['title'].' | '.($setting['business_name'] ?? config('app.name'))) : (($setting['seo_title'] ?? null) ?: (($setting['business_name'] ?? config('app.name')).' | Servis Potong Rumput'));
        $description = $portfolio['description'] ?? $setting['seo_description'] ?? $setting['intro'] ?? '';
    @endphp
    <title inertia>{{ $title }}</title>
    <meta name="description" inertia content="{{ $description }}">
    @if(str_starts_with(request()->path(), 'admin'))
        <meta name="robots" content="noindex,nofollow">
    @else
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ $portfolio['after_url'] ?? $portfolio['before_url'] ?? url($setting['hero_url'] ?? '/fs250.webp') }}">
    @endif
    @vite('resources/js/app.js')
    @inertiaHead
</head>
<body>
    @inertia
</body>
</html>
