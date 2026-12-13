<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $t) {
    $t->id();
    $t->string('code', 20)->unique();
    $t->string('name', 120);
    $t->string('slug', 140)->unique();
    $t->foreignId('category_id')->constrained();
    $t->string('active_ingredient', 150);
    $t->enum('class', ['bebas', 'bebas_terbatas', 'keras', 'psikotropika']);
    $t->string('packaging', 80);
    $t->string('unit', 20)->default('strip');
    $t->string('manufacturer', 100)->nullable();
    $t->string('bpom_number', 40)->nullable();
    $t->unsignedBigInteger('price');
    $t->unsignedInteger('min_stock')->default(10);
    $t->unsignedTinyInteger('weekly_limit')->nullable();
    $t->text('indication')->nullable();
    $t->text('dosage')->nullable();
    $t->text('contraindication')->nullable();
    $t->text('special_warning')->nullable();
    $t->boolean('is_active')->default(true);
    $t->timestamps();
});
    }

    public function down(): void
    {
        // opsional: Schema::dropIfExists('nama_tabel');
    }
};
