@extends('layouts.auth')
@section('title', 'Masuk ke sistem')
@section('bodyclass', 'staff')
@section('brand', 'Surya Pharma Medika')
@section('footnote', 'Area khusus staf apotek')
@section('content')
    @php $role = old('role', 'kasir'); @endphp
    <h2 style='margin:0'>Masuk ke sistem</h2>
    <p class='muted'>Pilih peran Anda untuk mengakses kasir, pengelolaan stok, atau persetujuan owner.</p>
    <form method='POST' action='{{ route('staff.login') }}'>
        @csrf
        <label>Masuk sebagai</label>
        <div class='row'>
            <label class='tab grow {{ $role === 'kasir' ? 'on' : '' }}' style='margin:0'><input type='radio' name='role' value='kasir' @checked($role === 'kasir')> Kasir</label>
            <label class='tab grow {{ $role === 'owner' ? 'on' : '' }}' style='margin:0'><input type='radio' name='role' value='owner' @checked($role === 'owner')> Owner</label>
        </div>
        <p class='alert a-ok' id='roleHint' style='margin-top:10px'></p>
        <label>Email atau ID pengguna</label>
        <input class='input' name='login' value='{{ old('login') }}' placeholder='kasir@suryapharma.com'>
        @error('login')<div class='error'>{{ $message }}</div>@enderror
        <div id='sipaBox'>
            <label>Nomor SIPA <small class='muted'>Surat Izin Praktik Apoteker</small></label>
            <input class='input mono' name='sipa_number' value='{{ old('sipa_number') }}' placeholder='503/SIPA-3171/2026/041'>
            @error('sipa_number')<div class='error'>{{ $message }}</div>@enderror
        </div>
        <label>Kata sandi</label>
        <input class='input' type='password' name='password'>
        @error('password')<div class='error'>{{ $message }}</div>@enderror
        <button class='btn' style='width:100%;margin-top:12px'>Masuk</button>
    </form>
@endsection
@push('scripts')
<script>
    const hints = {kasir: 'Kasir - Meja kasir reguler, GrabMart & Halodoc', owner: 'Owner - Ringkasan, persetujuan retur & laporan'};
    function sync() {
        const r = document.querySelector('input[name=role]:checked').value;
        document.getElementById('sipaBox').style.display = r === 'owner' ? 'block' : 'none';
        document.getElementById('roleHint').textContent = hints[r];
        document.querySelectorAll('.tab').forEach(t => t.classList.toggle('on', t.querySelector('input').checked));
    }
    document.querySelectorAll('input[name=role]').forEach(i => i.addEventListener('change', sync));
    sync();
</script>
@endpush
