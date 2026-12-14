@extends('layouts.staff')
@section('title', 'Pesanan Web')
@section('content')
<div class='row' style='margin-bottom:12px'>
    <a class='tab' href='{{ route('cashier.index') }}'>&larr; Kasir</a>
    <a class='tab {{ $tab === 'aktif' ? 'on' : '' }}' href='{{ route('staff.orders.index') }}'>Aktif</a>
    <a class='tab {{ $tab === 'selesai' ? 'on' : '' }}' href='{{ route('staff.orders.index', ['tab' => 'selesai']) }}'>Selesai / dibatalkan</a>
</div>
@forelse ($orders as $o)
    <div class='card' style='margin-bottom:12px'>
        <div class='row sp'>
            <div><strong class='mono'>#{{ $o->code }}</strong> &nbsp; {{ $o->buyer_name }} &middot; {{ $o->buyer_phone }}<br>
                <span class='muted'>{{ $o->delivery_method === 'ambil' ? 'Ambil di apotek' : 'Antar: ' . $o->address }} @if ($o->nik_masked)&middot; NIK {{ $o->nik_masked }}@endif</span></div>
            <span class='badge {{ $o->status === 'dibatalkan' ? 'b-red' : ($o->status === 'selesai' ? 'b-green' : 'b-amber') }}'>{{ \App\Models\Order::STEPS[$o->status] ?? 'Dibatalkan' }}</span>
        </div>
        <table class='t'>
            @foreach ($o->items as $i)<tr><td>{{ $i->medicine_name }}</td><td>{{ $i->qty }} x @rp($i->unit_price)</td><td class='r'>@rp($i->subtotal)</td></tr>@endforeach
            <tr><td colspan='2'><strong>Total</strong></td><td class='r'><strong>@rp($o->total)</strong></td></tr>
        </table>
        @if ($o->isActive())
            <div class='row' style='margin-top:10px'>
                <form method='POST' action='{{ route('staff.orders.advance', $o) }}'>@csrf @method('PATCH')<button class='btn'>Lanjutkan ke {{ \App\Models\Order::STEPS[$o->nextStatus()] }}</button></form>
                <form method='POST' action='{{ route('staff.orders.cancel', $o) }}' onsubmit='return confirm(&quot;Batalkan pesanan ini?&quot;)'>@csrf @method('PATCH')<button class='btn btn-d'>Batalkan</button></form>
            </div>
        @endif
    </div>
@empty
    <div class='card muted'>Tidak ada pesanan.</div>
@endforelse
{{ $orders->links('pagination::simple-bootstrap-3') }}
@endsection
