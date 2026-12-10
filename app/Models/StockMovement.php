<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
   protected $fillable = ['medicine_id', 'batch_id', 'type', 'qty', 'ref_type', 'ref_id', 'user_id', 'note'];
public function medicine() { return $this->belongsTo(Medicine::class); }
public function batch() { return $this->belongsTo(Batch::class); }
 
}
