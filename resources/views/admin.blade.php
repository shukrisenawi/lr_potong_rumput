@extends('layout')
@section('content')
<main class="wrap admin">
    <a href="{{ route('home') }}">← Laman utama</a>
    <h2>Admin LamanRapi</h2>
    @if($errors->any())<p class="alert alert-danger">{{ $errors->first() }}</p>@endif
    @if(session('ok'))<p class="alert alert-success">{{ session('ok') }}</p>@endif
    @guest
        <form method="post" action="{{ route('login') }}">@csrf
            <label>Kata laluan<input class="form-control" name="password" type="password" autocomplete="current-password" required></label>
            <button class="pill">Log Masuk</button>
        </form>
    @else
        <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-dark">Log keluar</button></form>
        <section>
            <h3>Telefon & harga permulaan</h3>
            <form method="post" action="{{ route('save') }}">@csrf
                <label>WhatsApp Malaysia (tanpa ruang)<input class="form-control" name="phone" type="tel" placeholder="01XXXXXXXX" required value="{{ old('phone',$settings->phone) }}"></label>
                @foreach($services as $key=>$name)
                    <label>{{ $name }} (RM)<input class="form-control" type="number" name="{{ $key }}" min="1" max="999999" required value="{{ old($key,$settings->$key) }}"></label>
                @endforeach
                <button class="pill">Simpan Tetapan</button>
            </form>
        </section>
        <section>
            <h3>Hasil kerja</h3>
            <form method="post" enctype="multipart/form-data" action="{{ route('upload') }}">@csrf
                <label>Tajuk<input class="form-control" name="caption" required maxlength="100"></label>
                <label>JPG, PNG, WebP, MP4 atau WebM (maks. 50 MB)<input class="form-control" name="file" type="file" accept=".jpg,.jpeg,.png,.webp,.mp4,.webm" required></label>
                <button class="pill">Muat Naik</button>
            </form>
            @include('media')
        </section>
        <section>
            <h3>Permintaan sebut harga</h3>
            @forelse($requests as $item)
                <form method="post" action="{{ route('dismiss',$item->id) }}" onsubmit="return confirm('Padam permintaan ini?')">@csrf @method('DELETE')
                    {{ $item->area }} <a href="tel:{{ $item->phone }}">{{ $item->phone }}</a>
                    <button class="btn btn-outline-danger">Padam</button>
                </form>
            @empty Tiada permintaan. @endforelse
        </section>
    @endguest
</main>
@endsection
