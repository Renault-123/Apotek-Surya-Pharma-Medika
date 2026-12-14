@extends('layouts.store')
@section('title', 'Keranjang')
@section('content')
@php $open = session('need_buyer') || $errors->hasAny(['name', 'nik', 'phone']); @endphp
<p class='muted' style='margin-top:20px'><a href='{{ route('home') }}'>Beranda</a> / Keranjang Belanja</p>
<div class='row sp'>
    <h1 style='margin:0'>Keranjang Belanja <span class='badge b-gray'>{{ $lines->count() }} Item Obat</span></h1>
    <a href='{{ route('catalog.index') }}'>Lanjut pilih obat &rarr;</a>
</div>
@if ($hasLimited)
    <div class='alert a-warn' style='margin-top:14px'><strong>Pemeriksaan Regulasi Obat Bebas Terbatas Aktif</strong><br>Pesanan Anda memuat obat dengan kuota regulasi pemerintah. Siapkan KTP fisik asli saat pengambilan di apotek atau saat kurir serah terima.</div>
@endif
<div class='grid' style='grid-template-columns:1.8fr 1fr;margin-top:16px'>
    <div class='card'>
        @forelse ($lines as $l)
            @php $m = $l['medicine']; @endphp
            <div class='row sp' style='padding:12px 0;border-bottom:1px solid var(--line)'>
                <div>
                    <span class='badge b-{{ $m->classColor() }}'>{{ $m->classLabel() }}</span>
                    @if ($m->weekly_limit)<span class='badge b-amber'>Batas Kuota: {{ $m->weekly_limit }} {{ $m->unit }} / minggu</span>@endif<br>
                    <strong>{{ $m->name }}</strong><br><span class='muted'>{{ $m->packaging }}</span>
                    @if ($l['remaining'] !== null)<br><small>Sisa kuota NIK {{ $user->name }}: <strong>{{ $l['remaining'] }} {{ $m->unit }}</strong> (pesanan ini: {{ $l['qty'] }})</small>@endif
                </div>
                <div style='text-align:right'>
                    <div class='muted'>Harga Satuan: @rp($m->price)</div>
                    <strong style='font-size:18px'>@rp($l['subtotal'])</strong>
                    <div class='row' style='justify-content:flex-end;margin-top:6px'>
                        <form class='row' method='POST' action='{{ route('cart.update', $m) }}'>@csrf @method('PATCH')
                            <input class='input' type='number' name='qty' value='{{ $l['qty'] }}' min='0' max='99' style='width:70px'><button class='btn btn-o btn-sm'>Ubah</button></form>
                        <form method='POST' action='{{ route('cart.remove', $m) }}'>@csrf @method('DELETE')<button class='btn btn-o btn-sm'>Hapus</button></form>
                    </div>
                </div>
            </div>
        @empty
            <p class='muted'>Keranjang masih kosong. <a href='{{ route('catalog.index') }}'>Pilih obat</a></p>
        @endforelse
    </div>
    <form class='card' method='POST' action='{{ route('orders.store') }}'>
        @csrf
        <h3 style='margin-top:0'>Ringkasan @if ($hasLimited)<span class='badge b-amber'>Berisi obat terbatas</span>@endif</h3>
        <div class='row sp'><span>Subtotal ({{ $lines->count() }} Item)</span><strong>@rp($total)</strong></div>
        <div class='row sp'><span>Segel Farmasi & Kantong Resep</span><span class='badge b-green'>GRATIS</span></div>
        <div class='row sp' style='margin:12px 0'><strong>Total</strong><strong style='font-size:22px;color:var(--g)'>@rp($total)</strong></div>
        <strong class='muted'>CARA MENERIMA</strong>
        <label class='alert a-ok' style='display:block;font-weight:400'><input type='radio' name='delivery_method' value='ambil' @checked(old('delivery_method', 'ambil') === 'ambil')> <strong>Ambil di apotek</strong><br><small>Siap dalam 15 menit &bull; Bebas antre di kasir/loket farmasi</small></label>
        <label class='alert' style='display:block;font-weight:400;border:1px solid var(--line)'><input type='radio' name='delivery_method' value='antar' @checked(old('delivery_method') === 'antar')> <strong>Antar ke alamat</strong><br><small>Kurir instan segel medis</small></label>
        <textarea class='input' id='addr' name='address' rows='2' placeholder='Alamat pengantaran lengkap'>{{ old('address') }}</textarea>
        @error('address')<div class='error'>{{ $message }}</div>@enderror
        <button class='btn' style='width:100%;margin-top:12px' @disabled($lines->isEmpty())>Lanjut &rarr;</button>
    </form>
</div>
<div class='modal-bg {{ $open ? 'open' : '' }}' id='buyerModal'>
    <form class='modal' method='POST' action='{{ route('cart.buyer') }}'>
        @csrf
        <h3 style='margin:0'>Data Diri Pembeli</h3>
        <p class='muted'>Wajib diisi untuk verifikasi kuota pembelian obat bebas terbatas</p>
        <label>Nama Lengkap</label><input class='input' name='name' value='{{ old('name', $user->name) }}'>
        @error('name')<div class='error'>{{ $message }}</div>@enderror
        <label>NIK (Nomor Induk Kependudukan)</label><input class='input mono' name='nik' maxlength='16' value='{{ old('nik') }}' placeholder='16 digit sesuai KTP'>
        @error('nik')<div class='error'>{{ $message }}</div>@enderror
        <label>No. HP / WhatsApp</label><input class='input' name='phone' value='{{ old('phone', $user->phone) }}' placeholder='08xx xxxx xxxx'>
        @error('phone')<div class='error'>{{ $message }}</div>@enderror
        <div class='alert a-ok' style='margin-top:12px'><small>Data dilindungi enkripsi dan hanya digunakan untuk verifikasi kuota BPOM. NIK disimpan sebagai hash satu arah.</small></div>
        <div class='row' style='justify-content:flex-end'><button type='button' class='btn btn-o' onclick='closeBuyer()'>Batal</button><button class='btn'>Simpan & Lanjut</button></div>
    </form>
</div>
@endsection
@push('scripts')
<script>
    function closeBuyer() { document.getElementById('buyerModal').classList.remove('open'); }
    const addr = document.getElementById('addr');
    function syncAddr() { addr.style.display = document.querySelector('input[name=delivery_method]:checked').value === 'antar' ? 'block' : 'none'; }
    document.querySelectorAll('input[name=delivery_method]').forEach(i => i.addEventListener('change', syncAddr));
    syncAddr();
</script>
@endpush
