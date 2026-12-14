@extends('layouts.store')
@section('title', 'Pesanan Saya')
@section('content')
<div class='row sp' style='margin:24px 0 14px'>
    <div><span class='muted'>PELACAKAN RESEP & OBAT</span><h1 style='margin:0'>Pesanan Saya</h1></div>
    <div class='row'>
        <a class='chip {{ $tab === 'berjalan' ? 'on' : '' }}' href='{{ route('orders.index') }}'>Berjalan</a>
        <a class='chip {{ $tab === 'riwayat' ? 'on' : '' }}' href='{{ route('orders.index', ['tab' => 'riwayat']) }}'>Riwayat</a>
    </div>
</div>
@forelse ($orders as $o)
    @if ($tab === 'berjalan')
        @php
            $limited = $o->items->first(fn ($i) => $i->medicine?->weekly_limit);
            $mins = $o->estimated_ready_at ? max(0, (int) ceil(now()->diffInMinutes($o->estimated_ready_at, false))) : null;
        @endphp
        <div class='card' style='margin-bottom:14px'>
            <div class='row sp'>
                <div><strong>Pesanan #{{ $o->code }}</strong> &nbsp; {{ $o->delivery_method === 'ambil' ? 'Ambil di Apotek' : 'Antar ke alamat' }}<br>
                    <span class='muted'>{{ $o->items->count() }} item &bull; @rp($o->total)</span></div>
                <span class='badge b-amber'>{{ \App\Models\Order::STEPS[$o->status] }}</span>
            </div>
            <div class='steps'>
                @foreach (\App\Models\Order::STEPS as $key => $label)
                    @php $i = array_search($key, array_keys(\App\Models\Order::STEPS)); $cls = $i < $o->stepIndex() ? 'done' : ($i === $o->stepIndex() ? 'now' : ''); @endphp
                    <div class='step {{ $cls }}'><i>{{ $i < $o->stepIndex() ? '✓' : $i + 1 }}</i>{{ $label }}</div>
                @endforeach
            </div>
            <div class='alert' style='background:#eef2f7'>Anda akan diberi tahu saat pesanan siap.@if ($limited) Bawa KTP asli untuk pengambilan obat terbatas (<strong>{{ $limited->medicine_name }}</strong>).@endif</div>
            <div class='row sp'>
                <span>@if ($mins !== null && $o->status !== 'siap_diambil')Estimasi siap: <strong>{{ $mins }} menit lagi</strong>@elseif ($o->status === 'siap_diambil')<strong>Pesanan siap diambil.</strong>@endif</span>
                <a class='btn btn-o btn-sm' href='https://wa.me/6281234567890'>Hubungi Apotek</a>
            </div>
        </div>
    @else
        <div class='card row sp' style='margin-bottom:12px'>
            <div>
                <strong>Pesanan #{{ $o->code }}</strong> <span class='muted'>{{ $o->created_at->translatedFormat('d M Y') }}</span>
                <span class='badge {{ $o->status === 'selesai' ? 'b-green' : 'b-red' }}'>{{ ucfirst($o->status) }}</span><br>
                <span class='muted'>{{ $o->items->count() }} item ({{ $o->items->map(fn ($i) => $i->medicine_name . ' ' . $i->qty)->implode(', ') }}) &bull; <strong>@rp($o->total)</strong></span>
            </div>
            <form method='POST' action='{{ route('orders.reorder', $o) }}'>@csrf<button class='btn'>Beli Lagi</button></form>
        </div>
    @endif
@empty
    <div class='card muted'>{{ $tab === 'berjalan' ? 'Tidak ada pesanan yang sedang berjalan.' : 'Belum ada riwayat pesanan.' }}</div>
@endforelse
@endsection
