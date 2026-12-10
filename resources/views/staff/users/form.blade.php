@extends('layouts.staff')
@section('title', $user->exists ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('content')
<form class='card' style='max-width:560px' method='POST' action='{{ $user->exists ? route('users.update', $user) : route('users.store') }}'>
    @csrf
    @if ($user->exists) @method('PUT') @endif
    @foreach ([['name', 'Nama', 'text'], ['email', 'Email', 'email'], ['username', 'ID pengguna (staf)', 'text'], ['phone', 'Nomor HP', 'text'], ['sipa_number', 'Nomor SIPA (khusus Owner)', 'text'], ['password', $user->exists ? 'Kata sandi baru (kosongkan jika tidak diubah)' : 'Kata sandi', 'password']] as [$n, $l, $t])
        <label>{{ $l }}</label>
        <input class='input' type='{{ $t }}' name='{{ $n }}' value='{{ $t === 'password' ? '' : old($n, $user->$n) }}'>
        @error($n)<div class='error'>{{ $message }}</div>@enderror
    @endforeach
    <div class='grid g2'>
        <div><label>Peran</label><select class='input' name='role'>
            @foreach (['pelanggan', 'kasir', 'owner'] as $r)<option value='{{ $r }}' @selected(old('role', $user->role) === $r)>{{ ucfirst($r) }}</option>@endforeach
        </select>@error('role')<div class='error'>{{ $message }}</div>@enderror</div>
        <div><label>Status</label><select class='input' name='status'>
            @foreach (['aktif', 'nonaktif'] as $s)<option value='{{ $s }}' @selected(old('status', $user->status) === $s)>{{ ucfirst($s) }}</option>@endforeach
        </select></div>
    </div>
    <div class='row' style='margin-top:16px'><button class='btn'>Simpan</button><a class='btn btn-o' href='{{ route('users.index') }}'>Batal</a></div>
</form>
@endsection
