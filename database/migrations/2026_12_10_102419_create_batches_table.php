<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
      Schema::create('batches', function (Blueprint $t) {
    $t->id();
    $t->foreignId('medicine_id')->constrained()->cascadeOnDelete();
    $t->string('batch_number', 40);
    $t->date('expiry_date');
    $t->unsignedInteger('initial_qty');
    $t->unsignedInteger('qty');
    $t->date('received_at');
    $t->enum('status', ['tersedia', 'karantina'])->default('tersedia');
    $t->timestamps();
    $t->unique(['medicine_id', 'batch_number']);
});  
    }

    public function down(): void
    {
        // opsional: Schema::dropIfExists('nama_tabel');
    }
};
