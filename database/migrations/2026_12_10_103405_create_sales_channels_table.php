<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_channels', function (Blueprint $t) {
    $t->id();
    $t->string('code', 20)->unique();
    $t->string('name', 40);
    $t->unsignedTinyInteger('commission_percent')->default(0);
    $t->string('settlement_label', 80);
    $t->boolean('is_online')->default(false);
    $t->timestamps();
});
    }

    public function down(): void
    {
        // opsional: Schema::dropIfExists('nama_tabel');
    }
};
