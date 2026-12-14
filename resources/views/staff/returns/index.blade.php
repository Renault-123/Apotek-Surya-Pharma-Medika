@extends('layouts.staff')
@section('title', 'Retur & pembatalan')
@section('content')
@php $owner = auth()->user()->isOwner(); @endphp
<div class='row sp' style='margin-bottom:12px'>
    <div class='row'>
        @foreach ([null => 'Semua', 'diajukan' => 'Diajukan', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $key => $label)
            <a class='tab {{ $status == $key ? 'on' : '' }}' href='{{ route('returns.index', array_filter(['status' => $key])) }}'>{{ $label }}</a>
        @endforeach
    </div>
    <a class='btn' href='{{ route('returns.create') }}'>+ Ajukan retur / pembatalan</a>
</div>
@unless ($owner)<div class='alert' style='background:var(--bbg)'>Pengajuan Anda diputuskan oleh Owner. Hanya Owner yang dapat memproses retur dan pembatalan.</div>@endunless
<div class='card'>
    <table class='t'>
        <tr><th>Kode</th><th>Jenis</th><th>Transaksi</th><th>Alasan</th><th>Status</th><th class='r'>Aksi</th></tr>
        @forelse ($requests as $q)
            <tr>
                <td class='mono'>{{ $q->code }}</td>
                <td><span class='badge {{ $q->type === 'retur' ? 'b-amber' : 'b-blue' }}'>{{ ucfirst($q->type) }}</span></td>
                <td class='mono'>{{ $q->sale->code }}<br><small class='muted'>{{ $q->saleItem ? $q->saleItem->medicine_name . ' x ' . $q->qty : 'Seluruh transaksi' }}</small></td>
                <td>{{ $q->reason }}<br><small class='muted'>Oleh {{ $q->requester->name }}</small></td>
                <td><span class='badge {{ ['diajukan' => 'b-amber', 'disetujui' => 'b-green', 'ditolak' => 'b-red'][$q->status] }}'>{{ ucfirst($q->status) }}</span>
                    @if ($q->review_note)<br><small class='muted'>{{ $q->review_note }}</small>@endif</td>
                <td class='r'>
                    @if ($q->status === 'diajukan')
                        @if ($owner)
                            <form method='POST' action='{{ route('returns.approve', $q) }}' class='row' style='justify-content:flex-end;margin-bottom:6px'>@csrf @method('PATCH')
                                <label style='margin:0;font-weight:400'><input type='checkbox' name='restock' value='1' checked> Stok kembali</label>
                                <input class='input' name='review_note' placeholder='Catatan' style='width:130px'><button class='btn btn-sm'>Setujui</button></form>
                            <form method='POST' action='{{ route('returns.reject', $q) }}' class='row' style='justify-content:flex-end'>@csrf @method('PATCH')
                                <input class='input' name='review_note' placeholder='Alasan menolak (wajib)' style='width:170px'><button class='btn btn-d btn-sm'>Tolak</button></form>
                        @else
                            <a class='btn btn-o btn-sm' href='{{ route('returns.edit', $q) }}'>Ubah</a>
                            <form method='POST' action='{{ route('returns.destroy', $q) }}' style='display:inline' onsubmit='return confirm(&quot;Hapus pengajuan ini?&quot;)'>@csrf @method('DELETE')<button class='btn btn-d btn-sm'>Hapus</button></form>
                        @endif
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan='6' class='muted'>Belum ada pengajuan.</td></tr>
        @endforelse
    </table>
    @error('review_note')<div class='error'>{{ $message }}</div>@enderror
    {{ $requests->links('pagination::simple-bootstrap-3') }}
</div>
@endsection
