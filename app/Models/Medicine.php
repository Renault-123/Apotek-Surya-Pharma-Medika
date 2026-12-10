<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    public const CLASSES = [
        'bebas' => ['Obat bebas', 'green'],
        'bebas_terbatas' => ['Bebas terbatas', 'blue'],
        'keras' => ['Obat keras', 'red'],
        'psikotropika' => ['Psikotropika', 'amber'],
    ];

    protected $fillable = [
        'code', 'name', 'slug', 'category_id', 'active_ingredient', 'class', 'packaging', 'unit',
        'manufacturer', 'bpom_number', 'price', 'min_stock', 'weekly_limit',
        'indication', 'dosage', 'contraindication', 'special_warning', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function category() { return $this->belongsTo(Category::class); }
    public function batches() { return $this->hasMany(Batch::class); }

    public function scopeActive($q) { return $q->where('is_active', true); }

    // Menambah kolom virtual `stock`: jumlah qty batch yang bisa dijual (FEFO)
    public function scopeWithStock($q)
    {
        return $q->withSum(['batches as stock' => fn ($b) => $b->sellable()], 'qty');
    }

    public function scopeSearch($q, ?string $s)
    {
        return $q->when($s, fn ($q) => $q->where(fn ($w) => $w
            ->where('name', 'like', '%' . $s . '%')
            ->orWhere('active_ingredient', 'like', '%' . $s . '%')
            ->orWhere('code', 'like', '%' . $s . '%')));
    }

    public function stockNow(): int { return (int) $this->batches()->sellable()->sum('qty'); }
    public function classLabel(): string { return self::CLASSES[$this->class][0]; }
    public function classColor(): string { return self::CLASSES[$this->class][1]; }

    // Obat lain berkandungan sama yang stoknya masih ada, termurah lebih dulu
    public function substitutes()
    {
        return static::active()->withStock()
            ->where('active_ingredient', $this->active_ingredient)
            ->where('id', '!=', $this->id)
            ->orderBy('price')->get()
            ->filter(fn ($m) => (int) $m->stock > 0)->values();
    }
}
