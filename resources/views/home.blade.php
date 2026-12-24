@extends('layout')
@section('content')
@php
    $phone = $settings->phone;
    $contact = $phone ? "https://wa.me/$phone?text=".rawurlencode('Salam, saya nak sebut harga potong rumput.') : '#hubungi';
    $photos = ['mow'=>0,'trim'=>4,'clear'=>2];
@endphp
<header id="utama">
    @foreach([3,4,2] as $id)
        <img class="scene {{ $loop->first?'shown':'' }}" src="{{ asset("lawn$id.jpg") }}" alt="" fetchpriority="{{ $loop->first?'high':'low' }}">
    @endforeach
    <div class="wrap">
        <nav>
            <a class="logo" href="#utama"><i data-icon="plant-2"></i>Laman<span>Rapi</span></a>
            <div id="links">
                <a href="#utama">Utama</a><a href="#servis">Servis & Harga</a>
                @if($works->count())<a href="#galeri">Hasil Kerja</a>@endif
                <a href="#soalan">Soalan Lazim</a>
            </div>
            <a class="pill" href="{{ $contact }}">Hubungi Kami <i data-icon="arrow-up-right"></i></a>
            <button class="menu" aria-label="Menu" aria-expanded="false" aria-controls="links"><i data-icon="menu-2"></i></button>
        </nav>
        <div class="intro">
            <div class="tag">Servis Potong Rumput</div>
            <h1>Rumput Pendek,<br><span>Laman Cantik.</span></h1>
            <p>Kami potong rumput, kemaskan tepi dan bersihkan laman rumah atau premis anda.</p>
            <div class="actions">
                <a class="pill {{ $phone ? 'desktop-chat' : '' }}" href="{{ $contact }}"><i data-icon="{{ $phone?'brand-whatsapp':'arrow-up-right' }}"></i>{{ $phone?'WhatsApp Kami':'Minta Sebut Harga' }}</a>
                <a class="pill outline" href="{{ $works->count()?'#galeri':'#servis' }}">{{ $works->count()?'Lihat Hasil Kerja':'Lihat Servis' }} <i data-icon="arrow-right"></i></a>
            </div>
        </div>
        <div class="controls">
            <b aria-live="polite">01</b><div class="track"></div>03
            <button aria-label="Foto sebelumnya" data-step="-1"><i data-icon="arrow-left"></i></button>
            <button aria-label="Foto seterusnya" data-step="1"><i data-icon="arrow-right"></i></button>
        </div>
    </div>
</header>
<main class="wrap">
    <section id="servis">
        <div class="tag">Servis Kami</div>
        <h2>Servis & Harga</h2>
        <div class="tiles">
            @foreach($services as $key=>$name)
                <a class="service" href="{{ $contact }}">
                    <img src="{{ asset('lawn'.$photos[$key].'.jpg') }}" alt="" loading="lazy">
                    <div><h3>{{ $name }}</h3>Mulai <strong>RM{{ $settings->$key }}</strong><i data-icon="arrow-up-right"></i></div>
                </a>
            @endforeach
        </div>
    </section>
    @if($works->count())
        <section id="galeri"><h2>Hasil Kerja</h2>@include('media')</section>
    @endif
    <section id="soalan">
        <h2>Soalan Lazim</h2>
        <details><summary>Bagaimana harga ditentukan?</summary>Harga bergantung pada keluasan laman, ketinggian rumput dan jenis kerja yang diperlukan.</details>
        <details><summary>Adakah kawasan saya diliputi?</summary>Berikan nama taman atau daerah anda di bahagian Hubungi Kami untuk semakan.</details>
        <details><summary>Apa yang perlu saya sediakan?</summary>Alihkan mainan, pasu kecil dan barang lain dari kawasan rumput sebelum kerja bermula.</details>
    </section>
    <section id="hubungi">
        <h2>Hubungi Kami</h2>
        @if($phone)
            <div class="actions"><a class="pill desktop-chat" href="{{ $contact }}"><i data-icon="brand-whatsapp"></i>WhatsApp Kami</a>
            <a href="tel:+{{ $phone }}">+{{ $phone }}</a></div>
        @else
            <p>Masukkan kawasan dan nombor telefon untuk kami hubungi anda dengan anggaran harga.</p>
            @if(session('ok'))<p role="status">{{ session('ok') }}</p>
            @else
                <form method="post" action="{{ route('enquire') }}">@csrf
                    <label>Kawasan<input class="form-control" name="area" required maxlength="150" value="{{ old('area') }}"></label>
                    <label>No. telefon<input class="form-control" type="tel" name="phone" required placeholder="01XXXXXXXX" value="{{ old('phone') }}"></label>
                    <button class="pill">Hantar Permintaan</button>
                    <div role="alert">{{ $errors->first() }}</div>
                </form>
            @endif
            @if(session('ok') || $errors->any())<script>location.hash='hubungi'</script>@endif
        @endif
    </section>
</main>
@if($phone)
    <div class="mobile-chat">
        <a class="pill" href="{{ $contact }}"><i data-icon="brand-whatsapp"></i>WhatsApp Kami</a>
    </div>
@endif
@endsection
