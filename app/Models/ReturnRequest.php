<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnRequest extends Model
{
    protected $fillable = ['code', 'type', 'sale_id', 'sale_item_id', 'qty', 'reason', 'note', 'status', 'requested_by', 'reviewed_by', 'reviewed_at', 'review_note', 'restock'];
protected function casts(): array { return ['reviewed_at' => 'datetime', 'restock' => 'boolean']; }
public function sale() { return $this->belongsTo(Sale::class); }
public function saleItem() { return $this->belongsTo(SaleItem::class); }
public function requester() { return $this->belongsTo(User::class, 'requested_by'); }
public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }

}
