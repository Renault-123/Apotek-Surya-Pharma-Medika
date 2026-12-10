@extends('layouts.store')
@section('title', 'Profil Saya')
@section('content')
    <h1>Profil Saya</h1>
    <form class='card' method='POST' action='{{ route('profile.update') }}' style='max-width:520px'>
        @csrf @method('PUT')
        <label>Email</label><input class='input' value='{{ $user->email }}' disabled>
        <label class='req'>Nama lengkap</label>
        <input class='input' name='name' value='{{ old('name', $user->name) }}'>
        @error('name')<div class='error'>{{ $message }}</div>@enderror
        <label>Nomor HP / WhatsApp</label>
        <input class='input' name='phone' value='{{ old('phone', $user->phone) }}'>
        @error('phone')<div class='error'>{{ $message }}</div>@enderror
        <label>NIK</label>
        <input class='input mono' value='{{ $user->nik_masked ?? 'Belum diisi. Diisi saat membeli obat terbatas.' }}' disabled>
        <button class='btn' style='margin-top:14px'>Simpan</button>
    </form>
@endsection
