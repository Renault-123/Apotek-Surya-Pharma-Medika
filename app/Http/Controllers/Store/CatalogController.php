<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Medicine;
use App\Services\NikQuota;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function visible()
    {
        return Medicine::active()->whereIn('class', ['bebas', 'bebas_terbatas']);
    }

    public function home(Request $r)
    {
        $categories = Category::whereIn('slug', ['flu', 'alergi', 'maag', 'antiseptik', 'vitamin'])->orderBy('id')->get();
        $cat = $r->kategori;
        $popular = $this->visible()->withStock()->with('category')
            ->when($cat, fn ($q, $c) => $q->whereHas('category', fn ($w) => $w->where('slug', $c)))
            ->orderByDesc('stock')->limit(4)->get();

        return view('catalog.home', compact('categories', 'popular', 'cat'));
    }

    public function index(Request $r)
    {
        $q = $this->visible()->withStock()->with('category')->search($r->q);
        if ($r->filter === 'tersedia') {
            $q->whereHas('batches', fn ($b) => $b->sellable()->where('qty', '>', 0));
        } elseif ($r->filter === 'terbatas') {
            $q->where('class', 'bebas_terbatas');
        }
        match ($r->urut) {
            'harga_desc' => $q->orderByDesc('price'),
            'nama' => $q->orderBy('name'),
            default => $q->orderBy('price'),
        };
        $medicines = $q->paginate(9)->withQueryString();

        return view('catalog.index', compact('medicines'));
    }

    public function show(Medicine $medicine, NikQuota $quota)
    {
        abort_unless($medicine->is_active && in_array($medicine->class, ['bebas', 'bebas_terbatas'], true), 404);
        $medicine->load('category');
        $stock = $medicine->stockNow();
        $nearestExpiry = $medicine->batches()->sellable()->where('qty', '>', 0)->min('expiry_date');
        $remaining = $quota->remaining($medicine, auth()->user()?->nik_hash);
        $substitutes = $stock === 0 ? $medicine->substitutes() : collect();

        return view('catalog.show', compact('medicine', 'stock', 'nearestExpiry', 'remaining', 'substitutes'));
    }
}