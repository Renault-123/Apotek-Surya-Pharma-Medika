@extends('layouts.staff')
@section('title', $rr->exists ? 'Ubah Pengajuan' : 'Ajukan Retur / Pembatalan')
@section('content')
<form class='card' style='max-width:620px' method='POST' action='{{ $rr->exists ? route('returns.update', $rr) : route('returns.store') }}'>
    @csrf
    @if ($rr->exists) @method('PUT') @endif
    <label>Jenis</label>
    <div class='row'>
        @foreach (['pembatalan' => 'Pembatalan seluruh transaksi', 'retur' => 'Retur satu item'] as $v => $l)
            <label style='font-weight:400;margin:0'><input type='radio' name='type' value='{{ $v }}' @checked(old('type', $rr->type) === $v)> {{ $l }}</label>
        @endforeach
    </div>
    @error('type')<div class='error'>{{ $message }}</div>@enderror
    <label>Transaksi (30 hari terakhir)</label>
    <select class='input' name='sale_id' id='saleSel'>
        <option value=''>- pilih transaksi -</option>
        @foreach ($sales as $s)<option value='{{ $s->id }}' @selected(old('sale_id', $rr->sale_id) == $s->id)>{{ $s->code }} &middot; {{ $s->channel->name }} &middot; Rp{{ number_format($s->total, 0, ',', '.') }}</option>@endforeach
    </select>
    @error('sale_id')<div class='error'>{{ $message }}</div>@enderror
    <div id='itemBox'>
        <label>Item yang diretur</label>
        <select class='input' name='sale_item_id' id='itemSel'>
            <option value=''>- pilih item -</option>
            @foreach ($sales as $s) @foreach ($s->items as $i)
                <option value='{{ $i->id }}' data-sale='{{ $s->id }}' @selected(old('sale_item_id', $rr->sale_item_id) == $i->id)>{{ $s->code }} &middot; {{ $i->medicine_name }} (jumlah {{ $i->qty }})</option>
            @endforeach @endforeach
        </select>
        @error('sale_item_id')<div class='error'>{{ $message }}</div>@enderror
        <label>Jumlah diretur</label><input class='input' type='number' name='qty' value='{{ old('qty', $rr->qty) }}' min='1'>
        @error('qty')<div class='error'>{{ $message }}</div>@enderror
    </div>
    <label>Alasan</label><input class='input' name='reason' value='{{ old('reason', $rr->reason) }}' placeholder='Contoh: Kemasan rusak'>
    @error('reason')<div class='error'>{{ $message }}</div>@enderror
    <label>Catatan tambahan</label><textarea class='input' name='note' rows='2'>{{ old('note', $rr->note) }}</textarea>
    <div class='row' style='margin-top:16px'><button class='btn'>Kirim ke Owner</button><a class='btn btn-o' href='{{ route('returns.index') }}'>Batal</a></div>
</form>
@endsection
@push('scripts')
<script>
    function sync() {
        const retur = document.querySelector('input[name=type]:checked')?.value === 'retur';
        document.getElementById('itemBox').style.display = retur ? 'block' : 'none';
        const sale = document.getElementById('saleSel').value;
        document.querySelectorAll('#itemSel option[data-sale]').forEach(o => { o.hidden = o.dataset.sale !== sale; });
    }
    document.querySelectorAll('input[name=type]').forEach(i => i.addEventListener('change', sync));
    document.getElementById('saleSel').addEventListener('change', sync);
    sync();
</script>
@endpush
