@extends('layouts.staff')
@section('title', 'Rekomendasi Obat Pengganti')
@section('content')
<div class='row sp' style='margin-bottom:16px;flex-wrap:wrap;gap:10px'>
    <div>
        <h1 style='margin:0'>Rekomendasi Obat Pengganti</h1>
        <span class='muted'>Daftar obat aktif yang stoknya kosong beserta alternatif zat aktif sama yang tersedia</span>
    </div>
    <form method='GET' class='row'>
        <input class='input' type='text' name='q' value='{{ request('q') }}' placeholder='Cari nama atau zat aktif...'>
        <button class='btn'>Cari</button>
    </form>
</div>

@forelse ($outOfStock as $m)
    <div class='card' style='margin-bottom:16px'>
        <div class='row sp' style='flex-wrap:wrap;gap:8px;margin-bottom:10px'>
            <div>
                <span class='badge b-red'>Stok Habis (0 {{ $m->unit }})</span>
                <span class='badge {{ 'b-' . $m->classColor() }}'>{{ $m->classLabel() }}</span>
                <span class='badge b-gray'>{{ $m->category->name }}</span>
                <h3 style='margin:6px 0 2px'>{{ $m->code }} &mdash; {{ $m->name }}</h3>
                <small class='muted'>Kandungan aktif: <strong>{{ $m->active_ingredient }}</strong> &bull; {{ $m->packaging }} &bull; Harga asal @rp($m->price)</small>
            </div>
        </div>

        @if ($m->substituteList->isNotEmpty())
            <table class='t'>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Obat Pengganti Tersedia</th>
                        <th>Kandungan Aktif</th>
                        <th>Golongan</th>
                        <th>Harga</th>
                        <th>Stok Tersedia</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($m->substituteList as $s)
                        @php $subStock = (int) ($s->stock ?? $s->stockNow()); @endphp
                        <tr>
                            <td><strong>{{ $s->code }}</strong></td>
                            <td>
                                <strong>{{ $s->name }}</strong><br>
                                <small class='muted'>{{ $s->packaging }}</small>
                            </td>
                            <td>{{ $s->active_ingredient }}</td>
                            <td><span class='badge {{ 'b-' . $s->classColor() }}'>{{ $s->classLabel() }}</span></td>
                            <td><strong>@rp($s->price)</strong></td>
                            <td><span class='badge b-green'>{{ $subStock }} {{ $s->unit }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class='alert a-warn' style='margin:0'>
                Belum ada obat pengganti dengan kandungan aktif <strong>{{ $m->active_ingredient }}</strong> yang tersedia stoknya saat ini.
            </div>
        @endif
    </div>
@empty
    <div class='card'>
        <p class='muted' style='margin:0'>Seluruh obat aktif memiliki stok tersedia atau tidak ada data yang sesuai pencarian.</p>
    </div>
@endforelse
@endsection