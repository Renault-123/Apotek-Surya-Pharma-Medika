<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('sales', function (Blueprint $t) {
    $t->id();
    $t->string('code', 20)->unique();
    $t->foreignId('sales_channel_id')->constrained();
    $t->foreignId('cashier_id')->constrained('users');
    $t->enum('payment_method', ['tunai', 'qris', 'debit', 'transfer_grabmart', 'transfer_halodoc']);
    $t->unsignedBigInteger('total');
    $t->unsignedBigInteger('commission_amount')->default(0);
    $t->unsignedBigInteger('net_received');
    $t->enum('status', ['selesai', 'dibatalkan'])->default('selesai');
    $t->timestamp('sold_at');
    $t->timestamps();
}); 
    }

    public function down(): void
    {
        // opsional: Schema::dropIfExists('nama_tabel');
    }
};
