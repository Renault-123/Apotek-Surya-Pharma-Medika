<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $t) {
    $t->id();
    $t->foreignId('order_id')->constrained()->cascadeOnDelete();
    $t->foreignId('medicine_id')->constrained();
    $t->string('medicine_name', 120);
    $t->string('packaging', 80);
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
