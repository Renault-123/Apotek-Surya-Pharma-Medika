<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $t) {
    $t->id();
    $t->foreignId('sale_id')->constrained()->cascadeOnDelete();
    $t->foreignId('medicine_id')->constrained();
    $t->string('medicine_name', 120);
    $t->unsignedBigInteger('unit_price');
    $t->unsignedInteger('qty');
    $t->unsignedBigInteger('subtotal');
    $t->timestamps();
});
    }

    public function down(): void
    {
        // opsional: Schema::dropIfExists('nama_tabel');
    }
};
