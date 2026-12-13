@php
    $stock = (int) $m->stock;
    $limited = (bool) $m->weekly_limit;
    $nik = auth()->user()?->hasNik();
    $rem = $limited ? app(\App\Services\NikQuota::class)->remaining($m, auth()->user()?->nik_hash) : null;
@endphp
<div class='card pcard {{ $limited ? 'limited' : '' }}' style='display:flex;flex-direction:column;gap:8px'>
    <div class='row sp'>
        <span class='badge b-gray'>{{ $m->category->name }}</span>
        @if ($stock === 0)<span class='badge b-red'>Stok Habis</span>
        @elseif ($limited)<span class='badge b-amber'>Terbatas (Maks {{ $m->weekly_limit }})</span>
        @else<span class='badge b-green'>Tersedia</span>@endif
    </div>
    <a href='{{ route('catalog.show', $m) }}' style='color:inherit'>
        <div style='height:90px;border-radius:10px;background:var(--gbg);display:grid;place-items:center;color:var(--gd);font-weight:700;margin-bottom:8px'>{{ $m->packaging }}</div>
        <strong>{{ $m->name }}</strong><br><span class='muted'>{{ $m->active_ingredient }}</span>
    </a>
    <div class='row sp'><span>Rp <strong style='font-size:18px'>{{ number_format($m->price, 0, ',', '.') }}</strong></span><span class='badge b-green'>Stok {{ $stock }}</span></div>
    @if ($limited)
        <div class='alert a-warn' style='margin:0'><small>Kuota minggu ini: {{ $nik ? 'tersisa ' . $rem . ' ' . $m->unit : 'diverifikasi dengan NIK saat membeli' }}</small></div>
    @endif
    @if ($stock === 0)
        <button class='btn' disabled>Stok Habis</button>
    @else
        <form method='POST' action='{{ Route::has('cart.add') ? route('cart.add') : '#' }}'>
            @csrf
            <input type='hidden' name='medicine_id' value='{{ $m->id }}'><input type='hidden' name='qty' value='1'>
            <button class='btn {{ $limited ? 'btn-w' : 'btn-o' }}' style='width:100%'>{{ $limited ? 'Verifikasi & Tambah' : '+ Tambah ke Keranjang' }}</button>
        </form>
    @endif
</div>