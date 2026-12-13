@php
    $cartCount = array_sum(session('cart', []));
    $u = auth()->user();
    $nav = [['home', 'Beranda', 'home'], ['catalog.index', 'Katalog', 'catalog.*'], ['orders.index', 'Pesanan', 'orders.*']];
@endphp
<div class='topbar'><div class='wrap row sp'>
    <span>Apotek Terdaftar Kemenkes RI &bull; SIA: 445/SIA/029/DPMPTSP/2023 &bull; SIPA: 19880415/SIPA/2021</span>
    <span>Buka: 07.30 - 22.00 WIB &bull; Jl. Surya Medika No. 12</span>
</div></div>
<header class='head'><div class='wrap'>
    <a class='logo' href='{{ route('welcome') }}'>APOTEK RESMI<br>Surya Pharma Medika</a>
    <nav class='nav'>
        @foreach ($nav as [$route, $label, $pattern])
            @if (Route::has($route))
                <a class='{{ request()->routeIs($pattern) ? 'on' : '' }}' href='{{ route($route) }}'>{{ $label }}</a>
            @endif
        @endforeach
    </nav>
    @if (Route::has('catalog.index'))
        <form class='grow' action='{{ route('catalog.index') }}'>
            <input class='input' name='q' value='{{ request('q') }}' placeholder='Cari obat, keluhan, vitamin...'>
        </form>
    @else
        <span class='grow'></span>
    @endif
    @if (Route::has('cart.index'))
        <a class='btn btn-o' href='{{ route('cart.index') }}'>Keranjang @if ($cartCount)<span class='badge b-red'>{{ $cartCount }}</span>@endif</a>
    @endif
    @auth
        <a class='row' href='{{ route('profile.show') }}'>
            <span class='avatar'>{{ $u->initials() }}</span>
            <span>{{ $u->name }}<br><small class='{{ $u->hasNik() ? '' : 'muted' }}'>{{ $u->hasNik() ? '&bull; NIK Tervalidasi' : 'NIK belum diisi' }}</small></span>
        </a>
        <form method='POST' action='{{ route('logout') }}'>@csrf<button class='btn btn-o btn-sm'>Keluar</button></form>
    @else
        <a class='btn' href='{{ route('login') }}'>Masuk</a>
    @endauth
</div></header>
