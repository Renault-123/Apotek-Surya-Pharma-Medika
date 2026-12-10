<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STEPS = [
        'diterima' => 'Diterima',
        'disiapkan' => 'Disiapkan',
        'siap_diambil' => 'Siap diambil',
        'selesai' => 'Selesai',
    ];

    protected $fillable = [
        'code', 'user_id', 'buyer_name', 'buyer_phone', 'nik_hash', 'nik_masked',
        'delivery_method', 'address', 'status', 'total', 'estimated_ready_at',
    ];

    protected function casts(): array
    {
        return ['estimated_ready_at' => 'datetime'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }

    public function isActive(): bool
    {
        return in_array($this->status, ['diterima', 'disiapkan', 'siap_diambil'], true);
    }

    public function stepIndex(): int
    {
        $i = array_search($this->status, array_keys(self::STEPS), true);
        return $i === false ? 0 : $i;
    }

    public function nextStatus(): ?string
    {
        return array_keys(self::STEPS)[$this->stepIndex() + 1] ?? null;
    }
}
