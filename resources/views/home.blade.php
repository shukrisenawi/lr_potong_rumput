@extends('layout')
@section('content')
@php
    $phone = $settings->phone ?: '60195168839';
    $contact = "https://wa.me/$phone?text=".rawurlencode('Salam, saya nak sebut harga potong rumput.');
    $photos = ['mow'=>'fs250-service.webp','trim'=>'lawn4.jpg','clear'=>'lawn2.jpg'];
@endphp
<header id="utama">
    <picture>
        <source media="(max-width:640px)" srcset="{{ asset('fs250-mobile.webp') }}">
        <img class="scene machine shown" src="{{ asset('fs250.webp') }}" alt="Mesin potong rumput STIHL FS 250" fetchpriority="high">
    </picture>
    <img class="scene" src="{{ asset('lawn4.jpg') }}" alt="" fetchpriority="low">
    <img class="scene" src="{{ asset('lawn2.jpg') }}" alt="" fetchpriority="low">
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
            <p>Kami gunakan STIHL FS 250 untuk memotong rumput dan mengemaskan tepi laman rumah atau premis anda.</p>
            <div class="actions">
                <a class="pill desktop-chat" href="{{ $contact }}"><i data-icon="brand-whatsapp"></i>WhatsApp Kami</a>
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
                    <img src="{{ asset($photos[$key]) }}" alt="" loading="lazy">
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
        <a class="pill" href="{{ $contact }}"><i data-icon="brand-whatsapp"></i>WhatsApp {{ substr($phone,1,3) }}-{{ substr($phone,4) }}</a>
    </section>
</main>
    <div class="mobile-chat">
        <a class="pill" href="{{ $contact }}"><i data-icon="brand-whatsapp"></i>WhatsApp Kami</a>
    </div>
@endsection
