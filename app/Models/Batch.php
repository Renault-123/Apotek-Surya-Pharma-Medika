<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $fillable = ['medicine_id', 'batch_number', 'expiry_date', 'initial_qty', 'qty', 'received_at', 'status'];

    protected function casts(): array
    {
        return ['expiry_date' => 'date', 'received_at' => 'date'];
    }

    public function medicine() { return $this->belongsTo(Medicine::class); }

    // Batch yang boleh dijual: tersedia dan belum lewat kedaluwarsa
    public function scopeSellable($q)
    {
        return $q->where('status', 'tersedia')->whereDate('expiry_date', '>=', today());
    }

    // Negatif jika sudah lewat
    public function daysLeft(): int
    {
        return (int) round(today()->diffInDays($this->expiry_date, false));
    }
}
