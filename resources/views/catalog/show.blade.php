@extends('layouts.store')
@section('title', $medicine->name)
@section('content')
@php $limited = (bool) $medicine->weekly_limit; $nik = auth()->user()?->hasNik(); $blocked = $stock === 0 || ($limited && $nik && $remaining === 0); @endphp
<p class='muted' style='margin-top:20px'><a href='{{ route('catalog.index') }}'>Katalog</a> / {{ $medicine->category->name }} / <strong>{{ $medicine->name }}</strong></p>
<div class='grid' style='grid-template-columns:1fr 1.5fr'>
    <div class='card'>
        <span class='badge b-green'>100% Produk Asli</span>
        <div style='height:260px;display:grid;place-items:center;background:var(--gbg);border-radius:12px;margin:12px 0;color:var(--gd);font-weight:800'>{{ $medicine->packaging }}</div>
        @if ($medicine->indication)<strong>Indikasi & Aturan Pakai Ringkas</strong><p>{{ $medicine->indication }}</p>@endif
        @if ($medicine->special_warning)<div class='alert a-warn'><strong>Peringatan Khusus:</strong> {{ $medicine->special_warning }}</div>@endif
    </div>
    <div>
        <div class='card'>
            <span class='badge {{ 'b-' . $medicine->classColor() }}'>{{ $medicine->classLabel() }}</span>
            <span class='badge b-gray'>{{ $medicine->active_ingredient }}</span>
            @if ($medicine->bpom_number)<span class='badge b-green'>BPOM {{ $medicine->bpom_number }}</span>@endif
            <h1 style='margin:8px 0 0'>{{ $medicine->name }}</h1>
            <p class='muted'>{{ $medicine->packaging }} @if ($medicine->manufacturer)&bull; Diproduksi oleh {{ $medicine->manufacturer }}@endif</p>
            <div style='font-size:32px;font-weight:800;color:var(--g)'>@rp($medicine->price) <small class='muted' style='font-size:13px'>/ {{ $medicine->unit }}</small></div>
            <div class='row' style='margin:12px 0'>
                @if ($stock > 0)<span class='badge b-green'>Tersedia di Apotek (Stok: {{ $stock }} {{ ucfirst($medicine->unit) }})</span>@else<span class='badge b-red'>Stok Habis</span>@endif
                @if ($limited)<span class='badge b-amber'>Maksimal {{ $medicine->weekly_limit }} {{ ucfirst($medicine->unit) }} / Minggu (Regulasi BPOM)</span>@endif
            </div>
            @if ($limited)
                <div class='alert a-warn'>
                    <strong>Ketentuan Khusus Obat Bebas Terbatas (Pengawasan NIK)</strong><br>
                    Pembelian dibatasi maksimal {{ $medicine->weekly_limit }} {{ $medicine->unit }} per minggu untuk mencegah penyalahgunaan obat.<br>
                    Status Kuota NIK Anda ({{ auth()->user()?->nik_masked ?? 'belum diverifikasi' }}):
                    @if ($nik)<span class='badge {{ $remaining > 0 ? 'b-green' : 'b-red' }}'>Tersisa {{ $remaining }} {{ ucfirst($medicine->unit) }}</span>
                    @else<span class='badge b-amber'>Diverifikasi saat checkout</span>@endif
                    <br><small>Wajib menunjukkan KTP saat verifikasi apoteker atau pengambilan di kasir.</small>
                </div>
            @endif
            <form method='POST' action='{{ Route::has('cart.add') ? route('cart.add') : '#' }}' class='row'>
                @csrf <input type='hidden' name='medicine_id' value='{{ $medicine->id }}'>
                <label style='margin:0'>Jumlah:</label>
                <input class='input' type='number' name='qty' value='1' min='1' max='{{ max(1, min($stock, $limited && $nik ? $remaining : $stock)) }}' style='width:90px'>
                <button class='btn grow' @disabled($blocked)>{{ $blocked ? 'Tidak dapat dipesan' : 'Tambah ke Keranjang' }}</button>
            </form>
        </div>
        <div class='card' style='margin-top:16px'>
            <h3 style='margin-top:0'>Informasi Medis & Farmakologi Lengkap</h3>
            <table class='t'>
                @foreach ([['Komposisi Aktif', $medicine->active_ingredient], ['Dosis Lazim', $medicine->dosage], ['Golongan Obat', $medicine->classLabel()], ['Kontraindikasi & Perhatian', $medicine->contraindication], ['Registrasi Resmi BPOM', $medicine->bpom_number]] as [$k, $v])
                    <tr><td><strong>{{ $k }}</strong></td><td>{{ $v ?: '-' }}</td></tr>
                @endforeach
                @if ($nearestExpiry)<tr><td><strong>Kedaluwarsa terdekat</strong></td><td>{{ \Illuminate\Support\Carbon::parse($nearestExpiry)->translatedFormat('F Y') }}</td></tr>@endif
            </table>
        </div>
        @if ($substitutes->isNotEmpty())
            <div class='alert a-ok' style='margin-top:16px'><strong>Stok habis. Pilihan pengganti berkandungan sama:</strong><br>
                @foreach ($substitutes as $s)<a href='{{ route('catalog.show', $s) }}'>{{ $s->name }}</a>@if (! $loop->last), @endif @endforeach</div>
        @endif
    </div>
</div>
<div class='alert a-ok row sp' style='margin-top:20px'><div><strong>Ragu dengan Dosis atau Efek Samping Obat Ini?</strong><br>Konsultasikan keluhan Anda langsung dengan Apoteker Penanggung Jawab tanpa dipungut biaya.</div><a class='btn' href='https://wa.me/6281234567890'>Tanya Apoteker (WhatsApp)</a></div>
@endsection