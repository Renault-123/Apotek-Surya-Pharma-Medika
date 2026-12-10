@extends('layouts.auth')
@section('title', 'Selamat Datang')
@section('content')
    <p class='muted' style='text-align:center'>Sistem Layanan Mandiri Pasien & Validasi Kuota Obat Resmi</p>
    <p style='text-align:center'><span class='badge b-green'>BPOM & Kemenkes RI</span> <span class='badge b-blue'>SIA: 446/APT/2023</span></p>
    <a class='btn' style='width:100%;margin:8px 0;justify-content:space-between' href='{{ route('login') }}'>
        <span>Masuk ke Akun<br><small>Sudah punya akun? Cek kuota & reservasi</small></span><span>&rarr;</span></a>
    <a class='btn btn-o' style='width:100%;margin:8px 0;justify-content:space-between' href='{{ route('register') }}'>
        <span>Buat Akun Baru<br><small>Pelanggan baru? Daftar dengan email</small></span><span>&rarr;</span></a>
    <p class='muted' style='text-align:center'>atau</p>
    <a class='btn btn-o' style='width:100%' href='{{ route('home') }}'>Lanjut sebagai Tamu</a>
    <div class='alert a-ok' style='margin-top:14px'><small>Pencatatan NIK terenkripsi satu arah dan hanya dipakai untuk verifikasi kuota pembelian obat bebas terbatas.</small></div>
    <small><a href='{{ route('about') }}'>Butuh Bantuan Apoteker? Lihat profil apotek</a></small>
@endsection
