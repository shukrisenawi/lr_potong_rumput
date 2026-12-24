@extends('layout')
@section('content')
<div class="studio-bar">
    <div class="wrap">
        <a class="logo" href="{{ route('login') }}"><i data-icon="plant-2"></i>Laman<span>Rapi</span></a>
        <a class="visit" href="{{ route('home') }}">Lihat laman <i data-icon="arrow-up-right"></i></a>
        @auth
            <form method="post" action="{{ route('logout') }}">@csrf<button>Log keluar</button></form>
        @endauth
    </div>
</div>
<main class="wrap studio">
    @guest
        <div class="signin panel">
            <h2>Log masuk admin</h2>
            <form method="post" action="{{ route('login') }}">@csrf
                <label>Kata laluan<input class="form-control" name="password" type="password" autocomplete="current-password" required></label>
                @error('password')<div role="alert">{{ $message }}</div>@enderror
                <button class="pill">Log Masuk</button>
            </form>
        </div>
    @else
        @php($settingsPage = request()->has('settings'))
        <div class="studio-tabs">
            <a class="{{ !$settingsPage?'current':'' }}" href="{{ route('login') }}"><i data-icon="photo"></i>Portfolio</a>
            <a class="{{ $settingsPage?'current':'' }}" href="{{ route('login',['settings'=>1]) }}"><i data-icon="settings"></i>Tetapan</a>
        </div>
        @if($errors->any())<p class="alert alert-danger" role="alert">{{ $errors->first() }}</p>@endif
        @if(session('ok'))<p class="alert alert-success" role="status">{{ session('ok') }}</p>@endif
        @if($project || request()->has('new'))
            @include('project')
        @elseif($settingsPage)
            <h2>Tetapan laman</h2>
            <form class="panel" method="post" action="{{ route('save') }}">@csrf
                <h3>Hubungi kami</h3>
                <label>Nombor WhatsApp Malaysia<input class="form-control" name="phone" type="tel" required value="{{ old('phone',substr($settings->phone,1)) }}"></label>
                <h3 class="mt-3">Harga permulaan</h3>
                @foreach($services as $key=>$name)
                    <label>{{ $name }} (RM)<input class="form-control" type="number" name="{{ $key }}" min="1" max="999999" required value="{{ old($key,$settings->$key) }}"></label>
                @endforeach
                <button class="pill">Simpan Tetapan</button>
            </form>
            @if($requests->count())
                <h3>Arkib permintaan</h3>
                @foreach($requests as $item)
                    <form method="post" action="{{ route('dismiss',$item->id) }}" onsubmit="return confirm('Padam permintaan ini?')">@csrf @method('DELETE')
                        {{ $item->area }} <a href="tel:{{ $item->phone }}">{{ $item->phone }}</a>
                        <button class="btn btn-outline-danger">Padam</button>
                    </form>
                @endforeach
            @endif
        @else
            <div class="studio-cover" style="--cover:url('{{ asset('lawn0.jpg') }}')">
                <h2>Portfolio kerja</h2>
                <p>Kongsi hasil kerja anda dengan pelanggan.</p>
                <a class="pill" href="{{ route('login',['new'=>1]) }}"><i data-icon="plus"></i>Tambah Projek</a>
            </div>
            <div class="portfolio-head">
                <h3>Semua projek ({{ $works->count() }})</h3>
                @if($works->isNotEmpty())
                    <input class="form-control" type="search" id="project-search" aria-label="Cari projek" placeholder="Cari tajuk atau lokasi">
                @endif
            </div>
            @if($works->isEmpty())
                <div class="empty">
                    <i data-icon="photo"></i>
                    <h3>Belum ada projek</h3>
                    <p>Pilih Tambah Projek untuk muat naik gambar, video atau pautan YouTube.</p>
                </div>
            @else
                @include('media')
                <p id="no-results" hidden>Tiada projek sepadan.</p>
            @endif
        @endif
    @endguest
</main>
@endsection
