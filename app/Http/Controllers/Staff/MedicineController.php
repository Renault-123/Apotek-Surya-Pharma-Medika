<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\MedicineRequest;
use App\Models\Batch;
use App\Models\Category;
use App\Models\Medicine;
use App\Models\OrderItem;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MedicineController extends Controller
{
    public function index(Request $r)
    {
        $golongan = $r->golongan;
        $q = Medicine::with('category')->withStock()->search($r->q);

        if (in_array($golongan, ['bebas', 'bebas_terbatas', 'keras', 'psikotropika'], true)) {
            $q->where('class', $golongan);
        }

        $medicines = $q->orderByDesc('is_active')->orderBy('name')->paginate(10)->withQueryString();

        $counts = [
            'all' => Medicine::count(),
            'keras' => Medicine::where('class', 'keras')->count(),
            'bebas' => Medicine::where('class', 'bebas')->count(),
            'bebas_terbatas' => Medicine::where('class', 'bebas_terbatas')->count(),
            'psikotropika' => Medicine::where('class', 'psikotropika')->count(),
        ];

        return view('staff.medicines.index', compact('medicines', 'golongan', 'counts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $medicine = new Medicine(['is_active' => true, 'min_stock' => 10]);

        return view('staff.medicines.form', compact('medicine', 'categories'));
    }

    public function store(MedicineRequest $r)
    {
        $data = $r->validated();
        $baseSlug = Str::slug($data['name']);
        $data['slug'] = Medicine::where('slug', $baseSlug)->exists()
            ? $baseSlug . '-' . Str::lower($data['code'])
            : $baseSlug;

        Medicine::create($data);

        return redirect()->route('medicines.index')->with('ok', 'Obat baru berhasil ditambahkan.');
    }

    public function edit(Medicine $medicine)
    {
        $categories = Category::orderBy('name')->get();

        return view('staff.medicines.form', compact('medicine', 'categories'));
    }

    public function update(MedicineRequest $r, Medicine $medicine)
    {
        $data = $r->validated();
        if ($medicine->name !== $data['name']) {
            $baseSlug = Str::slug($data['name']);
            $data['slug'] = Medicine::where('slug', $baseSlug)->where('id', '!=', $medicine->id)->exists()
                ? $baseSlug . '-' . Str::lower($data['code'])
                : $baseSlug;
        }

        $medicine->update($data);

        return redirect()->route('medicines.index')->with('ok', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Medicine $medicine)
    {
        $used = Batch::where('medicine_id', $medicine->id)->exists()
            || SaleItem::where('medicine_id', $medicine->id)->exists()
            || OrderItem::where('medicine_id', $medicine->id)->exists();

        if ($used) {
            $medicine->update(['is_active' => false]);

            return redirect()->route('medicines.index')
                ->with('ok', 'Obat sudah memiliki riwayat batch atau transaksi sehingga statusnya diubah menjadi Nonaktif.');
        }

        $medicine->delete();

        return redirect()->route('medicines.index')->with('ok', 'Data obat berhasil dihapus permanen.');
    }
}