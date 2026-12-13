@extends('layouts.store')
@section('title', 'Beranda')
@section('content')
    <section class='hero'>
        <span class='badge b-green'>Stok Farmasi Diperbarui Real-time</span>
        <h1 style='font-size:40px;margin:12px 0'>Cek stok obat sebelum Anda datang.</h1>
        <p style='max-width:520px'>Lihat ketersediaan obat secara langsung, booking pesanan tanpa biaya tambahan, lalu ambil obat di loket prioritas Apotek Surya Pharma Medika tanpa perlu antre lama.</p>
        <a class='btn btn-o' href='{{ route('catalog.index') }}'>Cari & Cek Stok Obat</a>
    </section>
    <div class='row sp'><strong class='muted'>KATEGORI OBAT POPULER</strong><a href='{{ route('catalog.index') }}'>Lihat Semua Kategori &rarr;</a></div>
    <div class='row' style='flex-wrap:wrap;margin:10px 0 24px'>
        <a class='chip {{ $cat ? '' : 'on' }}' href='{{ route('home') }}'>Semua Obat</a>
        @foreach ($categories as $c)
            <a class='chip {{ $cat === $c->slug ? 'on' : '' }}' href='{{ route('home', ['kategori' => $c->slug]) }}'>{{ $c->icon }} {{ $c->name }}</a>
        @endforeach
    </div>
    <div class='row sp'><div><h2 style='margin:0'>Obat Populer & Rutin</h2><span class='muted'>Ketersediaan obat terverifikasi di Apotek Surya Pharma Medika hari ini</span></div><span class='badge b-green'>Live Stok Tersedia</span></div>
    <div class='grid g4' style='margin:16px 0'>
        @forelse ($popular as $m) @include('catalog._card', ['m' => $m])
        @empty <p class='muted'>Belum ada obat pada kategori ini.</p> @endforelse
    </div>
    <div class='alert a-ok row'><div><strong>Ketentuan Pembelian Obat Bebas Terbatas (W)</strong><br>Sesuai regulasi Badan POM & Kemenkes, pembelian jenis obat bebas terbatas tertentu dibatasi maksimal <strong>2 strip per NIK per minggu</strong> untuk mencegah penyalahgunaan dan menjamin keamanan konsumsi obat Anda.</div><a href='{{ route('about') }}'>Baca Pedoman Resmi &rarr;</a></div>
@endsection