<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Admin tidak punya NIM dan prodi, jadi kedua kolom boleh kosong (null).
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim', 20)->nullable()->change();
            $table->string('prodi', 100)->nullable()->change();
        });

        // Kosongkan NIM dan prodi akun admin yang sudah ada
        DB::table('users')->where('role', 'admin')->update(['nim' => null, 'prodi' => null]);
    }

    public function down(): void
    {
        DB::table('users')->where('role', 'admin')->update(['nim' => 'admin', 'prodi' => 'Pengelola MarketPCR']);

        Schema::table('users', function (Blueprint $table) {
            $table->string('nim', 20)->nullable(false)->change();
            $table->string('prodi', 100)->nullable(false)->change();
        });
    }
};
