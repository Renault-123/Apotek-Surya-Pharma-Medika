<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
   protected $fillable = ['sale_id', 'medicine_id', 'medicine_name', 'unit_price', 'qty', 'subtotal'];
public function sale() { return $this->belongsTo(Sale::class); }
public function medicine() { return $this->belongsTo(Medicine::class); }
 
}
