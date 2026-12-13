@extends('layouts.store')
@section('title', 'Katalog')
@section('content')
    <div class='row sp' style='margin-top:24px'>
        <div>
            <h1 style='margin:0'>{{ request('q') ? 'Hasil Pencarian' : 'Katalog Obat' }}</h1>
            <span class='muted'>@if (request('q'))Kata kunci: <strong>{{ request('q') }}</strong> &bull; @endif Menampilkan {{ $medicines->count() }} dari {{ $medicines->total() }} produk terdaftar</span>
        </div>
        <form method='GET' class='row'>
            <input type='hidden' name='q' value='{{ request('q') }}'><input type='hidden' name='filter' value='{{ request('filter') }}'>
            <label style='margin:0'>URUTKAN:</label>
            <select class='input' name='urut' onchange='this.form.submit()'>
                <option value='harga_asc' @selected(request('urut') !== 'harga_desc' && request('urut') !== 'nama')>Harga: Terendah ke Tertinggi</option>
                <option value='harga_desc' @selected(request('urut') === 'harga_desc')>Harga: Tertinggi ke Terendah</option>
                <option value='nama' @selected(request('urut') === 'nama')>Nama A-Z</option>
            </select>
        </form>
    </div>
    <div class='row' style='margin:14px 0'>
        @foreach ([null => 'Semua', 'tersedia' => 'Tersedia', 'terbatas' => 'Terbatas'] as $key => $label)
            <a class='chip {{ request('filter') == $key ? 'on' : '' }}' href='{{ route('catalog.index', array_filter(['q' => request('q'), 'urut' => request('urut'), 'filter' => $key])) }}'>{{ $label }}</a>
        @endforeach
    </div>
    <div class='grid g3'>
        @forelse ($medicines as $m) @include('catalog._card', ['m' => $m])
        @empty <p class='muted'>Obat tidak ditemukan. Coba kata kunci lain.</p> @endforelse
    </div>
    <div style='margin:16px 0'>{{ $medicines->links('pagination::simple-bootstrap-4') }}</div>
@endsection