<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesChannel extends Model
{
    protected $fillable = ['code', 'name', 'commission_percent', 'settlement_label', 'is_online'];
protected function casts(): array { return ['is_online' => 'boolean']; }
public function sales() { return $this->hasMany(Sale::class); }

}
