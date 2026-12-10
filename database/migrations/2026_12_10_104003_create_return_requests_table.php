<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('return_requests', function (Blueprint $t) {
    $t->id();
    $t->string('code', 12)->unique();
    $t->enum('type', ['pembatalan', 'retur']);
    $t->foreignId('sale_id')->constrained('sales');
    $t->foreignId('sale_item_id')->nullable()->constrained('sale_items')->nullOnDelete();
    $t->unsignedInteger('qty')->nullable();
    $t->string('reason', 200);
    $t->text('note')->nullable();
    $t->enum('status', ['diajukan', 'disetujui', 'ditolak'])->default('diajukan');
    $t->foreignId('requested_by')->constrained('users');
    $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
    $t->timestamp('reviewed_at')->nullable();
    $t->string('review_note', 200)->nullable();
    $t->boolean('restock')->default(true);
    $t->timestamps();
});
    }

    public function down(): void
    {
        // opsional: Schema::dropIfExists('nama_tabel');
    }
};
