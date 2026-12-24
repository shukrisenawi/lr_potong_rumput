<!doctype html>
<html lang="ms">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LamanRapi | Servis Potong Rumput</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
@yield('content')
<footer class="wrap d-flex justify-content-between py-4 border-top">
    <a href="{{ route('home') }}">© {{ date('Y') }} LamanRapi</a>
    <a href="{{ route('login') }}">Admin</a>
</footer>
</body>
</html>
