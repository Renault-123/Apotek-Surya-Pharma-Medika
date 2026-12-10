<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = ['code', 'sales_channel_id', 'cashier_id', 'payment_method', 'total', 'commission_amount', 'net_received', 'status', 'sold_at'];
protected function casts(): array { return ['sold_at' => 'datetime']; }
public function channel() { return $this->belongsTo(SalesChannel::class, 'sales_channel_id'); }
public function cashier() { return $this->belongsTo(User::class, 'cashier_id'); }
public function items() { return $this->hasMany(SaleItem::class); }

}
