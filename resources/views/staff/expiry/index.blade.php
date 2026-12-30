@extends('layouts.staff')
@section('title', 'Monitoring Kedaluwarsa & Batch')
@section('content')
<div class='row sp' style='margin-bottom:16px'>
    <div>
        <span class='muted'>Pantau masa simpan batch obat, terima stok batch baru, dan karantina batch kedaluwarsa</span>
    </div>
</div>

<div class='card' style='margin-bottom:18px'>
    <h3 style='margin-top:0'>Terima Stok Batch Baru</h3>
    <form method='POST' action='{{ route('expiry.batch.store') }}'>
        @csrf
        <div class='grid g4' style='gap:12px;align-items:end'>
            <div>
                <label>Pilih Obat *</label>
                <select class='input' name='medicine_id' required>
                    <option value=''>-- Pilih Obat --</option>
                    @foreach ($medicines as $m)
                        <option value='{{ $m->id }}' @selected((string) old('medicine_id') === (string) $m->id)>
                            {{ $m->code }} - {{ $m->name }} ({{ $m->unit }})
                        </option>
                    @endforeach
                </select>
                @error('medicine_id')<small style='color:#dc2626'>{{ $message }}</small>@enderror
            </div>
            <div>
                <label>Nomor Batch *</label>
                <input class='input' type='text' name='batch_number' value='{{ old('batch_number') }}' placeholder='Contoh: SNM-2601' required>
                @error('batch_number')<small style='color:#dc2626'>{{ $message }}</small>@enderror
            </div>
            <div>
                <label>Tanggal Kedaluwarsa *</label>
                <input class='input' type='date' name='expiry_date' value='{{ old('expiry_date') }}' required>
                @error('expiry_date')<small style='color:#dc2626'>{{ $message }}</small>@enderror
            </div>
            <div>
                <label>Jumlah Masuk *</label>
                <div class='row'>
                    <input class='input' type='number' name='qty' value='{{ old('qty', 10) }}' min='1' required>
                    <button class='btn btn-o'>Simpan</button>
                </div>
                @error('qty')<small style='color:#dc2626'>{{ $message }}</small>@enderror
            </div>
        </div>
    </form>
</div>

<div class='row' style='margin-bottom:14px;flex-wrap:wrap'>
    @foreach (['aktif' => 'Batch Aktif (' . $counts['aktif'] . ')', 'segera' => 'Kedaluwarsa <= 90 Hari (' . $counts['segera'] . ')', 'karantina' => 'Karantina (' . $counts['karantina'] . ')'] as $key => $label)
        <a class='chip {{ $tab === $key ? 'on' : '' }}' href='{{ route('expiry.index', ['tab' => $key]) }}'>{{ $label }}</a>
    @endforeach
</div>

<div class='card' style='overflow-x:auto'>
    <table class='t'>
        <thead>
            <tr>
                <th>No. Batch</th>
                <th>Nama Obat</th>
                <th>Kategori</th>
                <th>Tanggal Kedaluwarsa</th>
                <th>Status Masa Simpan</th>
                <th>Sisa Qty</th>
                @if ($tab !== 'karantina')<th>Aksi</th>@endif
            </tr>
        </thead>
        <tbody>
            @forelse ($batches as $b)
                @php
                    $exp = \Illuminate\Support\Carbon::parse($b->expiry_date)->startOfDay();
                    $days = (int) now()->startOfDay()->diffInDays($exp, false);
                @endphp
                <tr>
                    <td><strong>{{ $b->batch_number }}</strong></td>
                    <td>
                        <strong>{{ $b->medicine->name }}</strong><br>
                        <small class='muted'>{{ $b->medicine->code }} &bull; {{ $b->medicine->packaging }}</small>
                    </td>
                    <td><span class='badge b-gray'>{{ $b->medicine->category->name }}</span></td>
                    <td>{{ $exp->translatedFormat('d M Y') }}</td>
                    <td>
                        @if ($b->is_quarantined)
                            <span class='badge b-gray'>Dikarantina</span>
                        @elseif ($days < 0)
                            <span class='badge b-red'>Lewat {{ abs($days) }} hari</span>
                        @elseif ($days === 0)
                            <span class='badge b-red'>Kedaluwarsa hari ini</span>
                        @elseif ($days <= 90)
                            <span class='badge b-amber'>Sisa {{ $days }} hari</span>
                        @else
                            <span class='badge b-green'>Aman ({{ $days }} hari)</span>
                        @endif
                    </td>
                    <td><strong>{{ $b->qty }}</strong> {{ $b->medicine->unit }}</td>
                    @if ($tab !== 'karantina')
                        <td>
                            <form method='POST' action='{{ route('expiry.quarantine', $b) }}' onsubmit="return confirm('Pindahkan batch {{ $b->batch_number }} ke karantina? Stok tidak akan bisa dijual lagi.')">
                                @csrf @method('PATCH')
                                <button class='btn' style="{{ $days <= 0 ? 'background:#dc2626; border-color:#dc2626; color:#fff;' : ($days <= 90 ? 'background:#facc15; border-color:#facc15; color:#422006;' : 'background:#16a34a; border-color:#16a34a; color:#fff;') }}">Karantina</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan='{{ $tab !== 'karantina' ? 7 : 6 }}' class='muted'>Tidak ada data batch pada tab ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div style='margin-top:14px'>{{ $batches->links('pagination::simple-bootstrap-4') }}</div>
@endsection