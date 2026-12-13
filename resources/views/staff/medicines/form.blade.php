@extends('layouts.staff')
@section('title', $medicine->exists ? 'Ubah Data Obat' : 'Tambah Obat Baru')
@section('content')
<div class='row sp' style='margin-bottom:16px'>
    <div>
        <h1 style='margin:0'>{{ $medicine->exists ? 'Ubah Data Obat' : 'Tambah Obat Baru' }}</h1>
        <span class='muted'>Lengkapi informasi farmakologi, harga, dan golongan regulasi BPOM</span>
    </div>
    <a class='btn' href='{{ route('medicines.index') }}'>&larr; Kembali ke Daftar</a>
</div>

<form method='POST' action='{{ $medicine->exists ? route('medicines.update', $medicine) : route('medicines.store') }}' class='card'>
    @csrf
    @if ($medicine->exists) @method('PUT') @endif

    <div class='grid g2' style='gap:14px'>
        <div>
            <label>Kode Obat *</label>
            <input class='input' type='text' name='code' value='{{ old('code', $medicine->code) }}' placeholder='Contoh: OBT-021' required>
            @error('code')<small style='color:#dc2626'>{{ $message }}</small>@enderror
        </div>
        <div>
            <label>Nama Obat *</label>
            <input class='input' type='text' name='name' value='{{ old('name', $medicine->name) }}' placeholder='Contoh: Paracetamol 500 mg' required>
            @error('name')<small style='color:#dc2626'>{{ $message }}</small>@enderror
        </div>
        <div>
            <label>Kategori *</label>
            <select class='input' name='category_id' required>
                <option value=''>-- Pilih Kategori --</option>
                @foreach ($categories as $c)
                    <option value='{{ $c->id }}' @selected((string) old('category_id', $medicine->category_id) === (string) $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            @error('category_id')<small style='color:#dc2626'>{{ $message }}</small>@enderror
        </div>
        <div>
            <label>Kandungan Zat Aktif *</label>
            <input class='input' type='text' name='active_ingredient' value='{{ old('active_ingredient', $medicine->active_ingredient) }}' placeholder='Contoh: Paracetamol 500 mg' required>
            @error('active_ingredient')<small style='color:#dc2626'>{{ $message }}</small>@enderror
        </div>
        <div>
            <label>Golongan Obat *</label>
            <select class='input' name='class' required>
                @foreach (['bebas' => 'Obat Bebas', 'bebas_terbatas' => 'Obat Bebas Terbatas', 'keras' => 'Obat Keras', 'psikotropika' => 'Psikotropika'] as $val => $lbl)
                    <option value='{{ $val }}' @selected(old('class', $medicine->class) === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
            @error('class')<small style='color:#dc2626'>{{ $message }}</small>@enderror
        </div>
        <div>
            <label>Batas Pembelian Mingguan per NIK (Khusus Bebas Terbatas)</label>
            <input class='input' type='number' name='weekly_limit' value='{{ old('weekly_limit', $medicine->weekly_limit) }}' placeholder='Kosongkan jika bukan Bebas Terbatas'>
            @error('weekly_limit')<small style='color:#dc2626'>{{ $message }}</small>@enderror
        </div>
        <div>
            <label>Kemasan *</label>
            <input class='input' type='text' name='packaging' value='{{ old('packaging', $medicine->packaging) }}' placeholder='Contoh: Strip 10 Tablet' required>
            @error('packaging')<small style='color:#dc2626'>{{ $message }}</small>@enderror
        </div>
        <div>
            <label>Satuan Jual *</label>
            <input class='input' type='text' name='unit' value='{{ old('unit', $medicine->unit) }}' placeholder='Contoh: strip, botol, tube' required>
            @error('unit')<small style='color:#dc2626'>{{ $message }}</small>@enderror
        </div>
        <div>
            <label>Harga Jual (Rp) *</label>
            <input class='input' type='number' name='price' value='{{ old('price', $medicine->price) }}' required>
            @error('price')<small style='color:#dc2626'>{{ $message }}</small>@enderror
        </div>
        <div>
            <label>Stok Minimum Peringatan *</label>
            <input class='input' type='number' name='min_stock' value='{{ old('min_stock', $medicine->min_stock) }}' required>
            @error('min_stock')<small style='color:#dc2626'>{{ $message }}</small>@enderror
        </div>
        <div>
            <label>Pabrik / Produsen</label>
            <input class='input' type='text' name='manufacturer' value='{{ old('manufacturer', $medicine->manufacturer) }}' placeholder='Contoh: Kimia Farma'>
            @error('manufacturer')<small style='color:#dc2626'>{{ $message }}</small>@enderror
        </div>
        <div>
            <label>Nomor Registrasi BPOM</label>
            <input class='input' type='text' name='bpom_number' value='{{ old('bpom_number', $medicine->bpom_number) }}' placeholder='Contoh: DBL9612414810A1'>
            @error('bpom_number')<small style='color:#dc2626'>{{ $message }}</small>@enderror
        </div>
    </div>

    <div style='margin-top:14px'>
        <label>Indikasi & Kegunaan</label>
        <textarea class='input' name='indication' rows='2'>{{ old('indication', $medicine->indication) }}</textarea>
    </div>
    <div style='margin-top:10px'>
        <label>Dosis & Aturan Pakai</label>
        <textarea class='input' name='dosage' rows='2'>{{ old('dosage', $medicine->dosage) }}</textarea>
    </div>
    <div style='margin-top:10px'>
        <label>Kontraindikasi & Perhatian</label>
        <textarea class='input' name='contraindication' rows='2'>{{ old('contraindication', $medicine->contraindication) }}</textarea>
    </div>
    <div style='margin-top:10px'>
        <label>Peringatan Khusus</label>
        <textarea class='input' name='special_warning' rows='2'>{{ old('special_warning', $medicine->special_warning) }}</textarea>
    </div>

    <div style='margin-top:14px'>
        <label style='display:inline-flex;align-items:center;gap:8px;cursor:pointer'>
            <input type='checkbox' name='is_active' value='1' @checked(old('is_active', $medicine->is_active))>
            Obat aktif dan dapat dijual / ditampilkan
        </label>
    </div>

    <div class='row' style='margin-top:18px'>
        <button class='btn btn-o'>{{ $medicine->exists ? 'Simpan Perubahan' : 'Simpan Obat' }}</button>
        <a class='btn' href='{{ route('medicines.index') }}'>Batal</a>
    </div>
</form>
@endsection