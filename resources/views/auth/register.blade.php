@extends('layouts.auth')
@section('title', 'Daftar Akun')
@section('content')
    <h2 style='text-align:center;margin:0'>Daftar Akun</h2>
    <p class='muted' style='text-align:center'>Lengkapi formulir di bawah ini untuk membuat akun baru.</p>
    <form method='POST' action='{{ route('register') }}'>
        @csrf
        <label class='req'>Alamat Email</label>
        <input class='input' type='email' name='email' value='{{ old('email') }}' placeholder='nama@email.com'>
        @error('email')<div class='error'>{{ $message }}</div>@enderror
        <div class='grid g2'>
            <div><label class='req'>Kata Sandi</label><input class='input' type='password' name='password' placeholder='Minimal 6 karakter'>
                @error('password')<div class='error'>{{ $message }}</div>@enderror</div>
            <div><label class='req'>Konfirmasi Kata Sandi</label><input class='input' type='password' name='password_confirmation' placeholder='Ulangi kata sandi'></div>
        </div>
        <label style='font-weight:400'><input type='checkbox' name='terms' value='1'> Saya menyetujui Ketentuan Layanan dan Kebijakan Privasi yang berlaku.</label>
        @error('terms')<div class='error'>{{ $message }}</div>@enderror
        <button class='btn' style='width:100%;margin-top:10px'>Daftar</button>
    </form>
    <p class='muted' style='text-align:center'>atau daftar dengan</p>
    <a class='btn btn-o' style='width:100%' href='{{ route('google.soon') }}'>Daftar dengan Google</a>
    <p style='text-align:center'>Sudah memiliki akun? <a href='{{ route('login') }}'><strong>Masuk</strong></a></p>
@endsection
