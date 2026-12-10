<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::table('users', function (Blueprint $t) {
    $t->string('username', 40)->nullable()->unique()->after('email');
    $t->enum('role', ['pelanggan', 'kasir', 'owner'])->default('pelanggan')->after('password');
    $t->enum('status', ['aktif', 'nonaktif'])->default('aktif')->after('role');
    $t->string('phone', 20)->nullable()->after('status');
    $t->string('nik_hash', 64)->nullable()->index()->after('phone');
    $t->string('nik_masked', 20)->nullable()->after('nik_hash');
    $t->string('sipa_number', 40)->nullable()->after('nik_masked');
    $t->timestamp('last_login_at')->nullable();
});
    }

    public function down(): void
    {
        // opsional: Schema::dropIfExists('nama_tabel');
    }
};
