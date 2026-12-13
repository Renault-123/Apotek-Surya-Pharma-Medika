@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
    <h2 style='text-align:center;margin:0'>Masuk ke Akun</h2>
    <p class='muted' style='text-align:center'>Masukkan email terdaftar untuk cek stok dan pemesanan obat.</p>
    <form method='POST' action='{{ route('login') }}'>
        @csrf
        <label>Alamat Email</label>
        <input class='input' type='email' name='email' value='{{ old('email') }}' placeholder='pasien@suryapharma.com'>
        @error('email')<div class='error'>{{ $message }}</div>@enderror
        <div class='row sp'><label>PIN / Kata Sandi</label><a href='{{ route('password.request') }}'>Lupa PIN?</a></div>
        <input class='input' type='password' name='password'>
        @error('password')<div class='error'>{{ $message }}</div>@enderror
        <label style='font-weight:400'><input type='checkbox' name='remember'> Ingat sesi login</label>
        <button class='btn' style='width:100%;margin-top:8px'>Masuk &rarr;</button>
    </form>
    <p class='muted' style='text-align:center'>ATAU MASUK DENGAN</p>
    <a class='btn btn-o' style='width:100%' href='{{ route('google.soon') }}'>Masuk dengan Google</a>
    <p style='text-align:center'>Belum punya akun? <a href='{{ route('register') }}'><strong>Daftar Sekarang</strong></a></p>
@endsection
