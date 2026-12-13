@extends('layouts.staff')
@section('title', 'Ringkasan')
@section('content')
    <div class='grid g4'>
        @foreach ([['Penjualan reguler hari ini', $cards['reguler'], true], ['GrabMart (ke rekening)', $cards['grabmart'], true], ['Halodoc (ke rekening)', $cards['halodoc'], true], ['Retur bulan ini', $cards['retur'], false]] as [$label, $val, $money])
            <div class='card'><div class='muted'>{{ $label }}</div>
                <h2 style='margin:8px 0 0'>@if ($money)@rp($val)@else{{ $val }}@endif</h2></div>
        @endforeach
    </div>
    <div class='grid g2' style='margin-top:16px'>
        <div class='card'>
            <div class='row sp'><strong>Perlu perhatian</strong><span class='muted'>{{ collect([$near, $soon, $empty])->filter->isNotEmpty()->count() }} pesan aktif</span></div>
            @if ($near->isNotEmpty())
                <div class='alert a-err' style='margin-top:12px'><strong>{{ $near->count() }} obat</strong> kedaluwarsa dalam 30 hari atau sudah lewat. Pisahkan dari rak penjualan.<br>
                    <small>{{ $near->map(fn ($b) => $b->medicine->name . ' (' . $b->daysLeft() . ' hari, stok ' . $b->qty . ')')->implode(' · ') }}</small></div>
            @endif
            @if ($soon->isNotEmpty())
                <div class='alert a-warn'><strong>{{ $soon->count() }} obat</strong> kedaluwarsa dalam 90 hari. Prioritaskan penjualan atau retur ke distributor.<br>
                    <small>{{ $soon->map(fn ($b) => $b->medicine->name . ' (' . $b->daysLeft() . ' hari)')->implode(' · ') }}</small></div>
            @endif
            @if ($empty->isNotEmpty())
                <div class='alert' style='background:var(--bbg)'><strong>{{ $empty->count() }} obat</strong> stok kosong. Lihat rekomendasi pengganti dengan kandungan sama.<br>
                    <small>{{ $empty->map(function ($m) {
                        $s = $m->substitutes();
                        return $m->name . ($s->isNotEmpty() ? ' (ganti: ' . $s->pluck('name')->implode(' / ') . ')' : '');
                    })->implode(' · ') }}</small></div>
            @endif
        </div>
        <div class='card'>
            <div class='row sp'><strong>Alur operasional</strong><span class='muted'>SOP harian</span></div>
            @foreach ([['Pengadaan & penerimaan barang', 'Catat batch dan tanggal kedaluwarsa'], ['Penjualan', 'Reguler, GrabMart, Halodoc dibedakan'], ['Retur & pembatalan', 'Hanya owner yang bisa memproses'], ['Pantau kedaluwarsa & stok', 'Pengingat otomatis 90 / 30 hari']] as $i => [$t, $d])
                <div style='padding:10px 0;border-bottom:1px solid var(--line)'><strong>{{ $i + 1 }}. {{ $t }}</strong><br><span class='muted'>{{ $d }}</span></div>
            @endforeach
        </div>
    </div>
@endsection
