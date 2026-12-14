@extends('layouts.staff')
@section('title', auth()->user()->isOwner() ? 'Pesanan' : 'Kasir & pesanan')
@section('content')
@php
    $labels = ['reguler' => 'Reguler (kasir)', 'grabmart' => 'GrabMart', 'halodoc' => 'Halodoc'];
    $pay = ['tunai' => 'Tunai', 'qris' => 'QRIS', 'debit' => 'Debit', 'transfer_grabmart' => 'Transfer GrabMart', 'transfer_halodoc' => 'Transfer Halodoc'];
    $online = $channel->is_online;
@endphp
<div class='row' style='margin-bottom:12px'>
    @foreach ($labels as $code => $label)
        <a class='tab {{ $channel->code === $code ? 'on' : '' }}' href='{{ route('cashier.index', ['channel' => $code]) }}'>{{ $label }}</a>
    @endforeach
    <a class='tab' href='{{ route('staff.orders.index') }}'>Pesanan Web</a>
</div>
<div class='alert {{ $online ? 'a-ok' : '' }}' style='{{ $online ? '' : 'background:var(--bbg)' }}'>
    @if ($online)Pesanan online. Dana dari {{ $channel->name }} masuk langsung ke rekening bank apotek, bukan ke laci kasir.
    @else Pembayaran di kasir: tunai, QRIS, atau debit. Masuk laci kasir / rekening toko sesuai metode.@endif
</div>
<div class='grid' style='grid-template-columns:1.6fr 1fr;align-items:start'>
    <div class='card'>
        <div class='row sp'><strong>Pilih obat</strong><span class='muted'>{{ $medicines->count() }} item tersedia</span></div>
        <form method='GET' style='margin:10px 0'><input type='hidden' name='channel' value='{{ $channel->code }}'>
            <input class='input' name='q' value='{{ request('q') }}' placeholder='Cari nama atau kandungan'></form>
        @foreach ($medicines as $m)
            @php $empty = (int) $m->stock === 0; @endphp
            <div class='row sp' style='padding:9px 0;border-bottom:1px solid var(--line);{{ $empty ? 'opacity:.6' : 'cursor:pointer' }}' @if (! $empty) onclick='addItem({{ $m->id }})' @endif>
                <div><strong>{{ $m->name }}</strong><br><span class='muted'>{{ $m->active_ingredient }} &middot; stok {{ (int) $m->stock }}</span></div>
                <div class='row'><span class='badge b-{{ $m->classColor() }}'>{{ $m->classLabel() }}</span>@if ($empty)<span class='badge b-red'>Kosong</span>@endif<strong>@rp($m->price)</strong></div>
            </div>
        @endforeach
    </div>
    <form class='card' id='saleForm' method='POST' action='{{ route('cashier.store') }}'>
        @csrf
        <input type='hidden' name='channel' value='{{ $channel->code }}'>
        <div class='row sp'><strong>Keranjang - {{ $labels[$channel->code] }}</strong><span class='badge {{ $online ? 'b-green' : 'b-blue' }}'>{{ $online ? 'Online' : 'Kasir' }}</span></div>
        <div id='lines' style='margin:12px 0'></div>
        <div id='hidden'></div>
        @unless ($online)
            <label>Metode pembayaran</label>
            <select class='input' name='payment_method'>@foreach (['tunai', 'qris', 'debit'] as $p)<option value='{{ $p }}' @selected(old('payment_method') === $p)>{{ $pay[$p] }}</option>@endforeach</select>
            @error('payment_method')<div class='error'>{{ $message }}</div>@enderror
        @endunless
        <label id='rxBox' style='display:none;font-weight:400'><input type='checkbox' name='rx_checked' value='1'> Resep dokter sudah diperiksa (obat keras / psikotropika)</label>
        @error('items')<div class='error'>{{ $message }}</div>@enderror
        <hr style='border:0;border-top:1px solid var(--line)'>
        <div class='row sp'><span>Subtotal</span><strong id='sub'>Rp0</strong></div>
        @if ($online)
            <div class='row sp'><span>Perkiraan komisi platform ({{ $channel->commission_percent }}%)</span><span id='com'>-Rp0</span></div>
            <div class='row sp'><span>Dana masuk ke</span><span>{{ $channel->settlement_label }}</span></div>
            <div class='row sp'><strong>Diterima apotek</strong><strong id='net' style='font-size:20px;color:var(--g)'>Rp0</strong></div>
        @else
            <div class='row sp'><span>Dana masuk ke</span><span>{{ $channel->settlement_label }}</span></div>
            <div class='row sp'><strong>Total bayar</strong><strong id='net' style='font-size:20px'>Rp0</strong></div>
        @endif
        <button class='btn' id='submitBtn' style='width:100%;margin-top:12px' disabled>Selesaikan transaksi</button>
    </form>
</div>
<div class='card' style='margin-top:16px'>
    <div class='row sp'><strong>Transaksi hari ini</strong><span class='muted'>{{ $transactions->count() }} transaksi</span></div>
    <table class='t'>
        <tr><th>No.</th><th>Saluran</th><th>Jam</th><th>Pembayaran</th><th class='r'>Total</th></tr>
        @foreach ($transactions as $t)
            <tr><td class='mono'>{{ $t->code }}</td><td><span class='badge {{ $t->channel->is_online ? 'b-green' : 'b-blue' }}'>{{ $t->channel->name }}</span></td>
                <td>{{ $t->sold_at->format('H:i') }}</td><td>{{ $pay[$t->payment_method] }} @if ($t->status === 'dibatalkan')<span class='badge b-red'>Dibatalkan</span>@endif</td><td class='r'><strong>@rp($t->total)</strong></td></tr>
        @endforeach
    </table>
</div>
@endsection
@push('scripts')
<script>
    const meds = @json($medicineJson);
    const percent = {{ $channel->commission_percent }};
    const cart = {};
    const rp = n => 'Rp' + Math.round(n).toLocaleString('id-ID');
    function addItem(id) { chg(id, 1); }
    function chg(id, d) {
        const q = (cart[id] || 0) + d;
        if (q <= 0) delete cart[id]; else cart[id] = Math.min(q, meds[id].stock);
        render();
    }
    function render() {
        let sub = 0, rx = false, html = '', hid = '';
        Object.keys(cart).forEach((id, i) => {
            const m = meds[id], q = cart[id];
            sub += m.price * q; rx = rx || m.rx;
            html += `<div class='row sp' style='margin-bottom:8px'><div><strong>${m.name}</strong><br><small class='muted'>${rp(m.price)} x ${q}</small></div>` +
                `<div class='row'><button type='button' class='btn btn-o btn-sm' onclick='chg(${id},-1)'>-</button><span>${q}</span><button type='button' class='btn btn-o btn-sm' onclick='chg(${id},1)'>+</button></div></div>`;
            hid += `<input type='hidden' name='items[${i}][medicine_id]' value='${id}'><input type='hidden' name='items[${i}][qty]' value='${q}'>`;
        });
        const com = Math.round(sub * percent / 100);
        document.getElementById('lines').innerHTML = html || '<p class="muted">Belum ada obat. Pilih obat dari daftar.</p>';
        document.getElementById('hidden').innerHTML = hid;
        document.getElementById('sub').textContent = rp(sub);
        const comEl = document.getElementById('com');
        if (comEl) comEl.textContent = '-' + rp(com);
        document.getElementById('net').textContent = rp(sub - com);
        document.getElementById('rxBox').style.display = rx ? 'block' : 'none';
        document.getElementById('submitBtn').disabled = Object.keys(cart).length === 0;
    }
    render();
</script>
@endpush
