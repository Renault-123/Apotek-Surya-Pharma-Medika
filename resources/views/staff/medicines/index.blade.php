@extends('layouts.staff')
@section('title', 'Data Obat & Kategori')
@section('content')
@php $isOwner = auth()->user()->role === 'owner'; @endphp
<div class='row sp' style='margin-bottom:16px'>
    <div>
        <h1 style='margin:0'>Data Obat & Kategori</h1>
        <span class='muted'>Kelola master obat, golongan regulasi BPOM, dan batas stok minimum</span>
    </div>
    @if ($isOwner)
        <a class='btn btn-o' href='{{ route('medicines.create') }}'>+ Tambah Obat</a>
    @endif
</div>

<div class='row sp' style='flex-wrap:wrap;gap:10px;margin-bottom:14px'>
    <div class='row' style='flex-wrap:wrap'>
        @foreach ([null => 'Semua (' . $counts['all'] . ')', 'keras' => 'Obat Keras (' . $counts['keras'] . ')', 'bebas' => 'Obat Bebas (' . $counts['bebas'] . ')', 'bebas_terbatas' => 'Bebas Terbatas (' . $counts['bebas_terbatas'] . ')', 'psikotropika' => 'Psikotropika (' . $counts['psikotropika'] . ')'] as $key => $label)
            <a class='chip {{ $golongan === $key ? 'on' : '' }}' href='{{ route('medicines.index', array_filter(['golongan' => $key, 'q' => request('q')])) }}'>{{ $label }}</a>
        @endforeach
    </div>
    <form method='GET' class='row'>
        @if ($golongan)<input type='hidden' name='golongan' value='{{ $golongan }}'>@endif
        <input class='input' type='text' name='q' value='{{ request('q') }}' placeholder='Cari kode, nama, kandungan...'>
        <button class='btn'>Cari</button>
    </form>
</div>

<div class='card' style='overflow-x:auto'>
    <table class='t'>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Obat & Kandungan</th>
                <th>Kategori</th>
                <th>Golongan</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                @if ($isOwner)<th>Aksi</th>@endif
            </tr>
        </thead>
        <tbody>
            @forelse ($medicines as $m)
                @php $stock = (int) $m->stock; @endphp
                <tr>
                    <td><strong>{{ $m->code }}</strong></td>
                    <td>
                        <strong>{{ $m->name }}</strong><br>
                        <small class='muted'>{{ $m->active_ingredient }} &bull; {{ $m->packaging }}</small>
                    </td>
                    <td><span class='badge b-gray'>{{ $m->category->name }}</span></td>
                    <td>
                        <span class='badge {{ 'b-' . $m->classColor() }}'>{{ $m->classLabel() }}</span>
                        @if ($m->weekly_limit)<br><small class='muted'>Maks {{ $m->weekly_limit }}/{{ $m->unit }}/mgg</small>@endif
                    </td>
                    <td>@rp($m->price)</td>
                    <td>
                        <span class='badge {{ $stock === 0 ? 'b-red' : ($stock <= $m->min_stock ? 'b-amber' : 'b-green') }}'>
                            {{ $stock }} {{ $m->unit }}
                        </span>
                    </td>
                    <td>
                        @if ($m->is_active)<span class='badge b-green'>Aktif</span>
                        @else<span class='badge b-amber'>Nonaktif</span>@endif
                    </td>
                    @if ($isOwner)
                        <td>
                            <div class='row'>
                                <a class='btn' href='{{ route('medicines.edit', $m) }}'>Ubah</a>
                                <form method='POST' action='{{ route('medicines.destroy', $m) }}' onsubmit="return confirm('Hapus atau nonaktifkan obat {{ $m->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class='btn btn-d'>Hapus</button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan='{{ $isOwner ? 8 : 7 }}' class='muted'>Belum ada data obat yang sesuai filter.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style='margin-top:14px'>{{ $medicines->links('pagination::simple-bootstrap-4') }}</div>
@endsection