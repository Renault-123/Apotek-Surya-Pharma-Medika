<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
     Schema::create('stock_movements', function (Blueprint $t) {
    $t->id();
    $t->foreignId('medicine_id')->constrained();
    $t->foreignId('batch_id')->constrained();
    $t->enum('type', ['masuk', 'keluar', 'kembali', 'karantina']);
    $t->unsignedInteger('qty');
    $t->string('ref_type', 30)->nullable();
    $t->unsignedBigInteger('ref_id')->nullable();
    $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
    $t->string('note')->nullable();
    $t->timestamps();
    $t->index(['ref_type', 'ref_id']);
});  
    }

    public function down(): void
    {
        // opsional: Schema::dropIfExists('nama_tabel');
    }
};
