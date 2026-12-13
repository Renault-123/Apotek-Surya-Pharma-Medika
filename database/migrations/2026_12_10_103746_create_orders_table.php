<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('orders', function (Blueprint $t) {
    $t->id();
    $t->string('code', 10)->unique();
    $t->foreignId('user_id')->constrained();
    $t->string('buyer_name', 80);
    $t->string('buyer_phone', 20);
    $t->string('nik_hash', 64)->nullable()->index();
    $t->string('nik_masked', 20)->nullable();
    $t->enum('delivery_method', ['ambil', 'antar'])->default('ambil');
    $t->text('address')->nullable();
    $t->enum('status', ['diterima', 'disiapkan', 'siap_diambil', 'selesai', 'dibatalkan'])->default('diterima');
    $t->unsignedBigInteger('total');
    $t->timestamp('estimated_ready_at')->nullable();
    $t->timestamps();
});  
    }

    public function down(): void
    {
        // opsional: Schema::dropIfExists('nama_tabel');
    }
};
