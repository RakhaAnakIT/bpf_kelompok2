<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel foto barang: 1 barang bisa punya banyak foto (maksimal 6).
     * Kolom "gambar" di tabel pembeli_penjual tetap dipakai sebagai foto utama (foto pertama).
     */
    public function up(): void
    {
        Schema::create('gambar_barang', function (Blueprint $table) {
            $table->increments('gambar_barang_id');
            $table->unsignedInteger('pembeli_penjual_id');
            $table->string('gambar');
            $table->unsignedTinyInteger('urutan')->default(0);
            $table->timestamps();

            // Barang dihapus -> data fotonya ikut terhapus
            $table->foreign('pembeli_penjual_id')->references('pembeli_penjual_id')->on('pembeli_penjual')->onDelete('cascade');
        });

        // Pindahkan foto lama (1 foto per barang) ke tabel baru sebagai foto pertama
        $barangLama = DB::table('pembeli_penjual')->whereNotNull('gambar')->get();
        foreach ($barangLama as $barang) {
            DB::table('gambar_barang')->insert([
                'pembeli_penjual_id' => $barang->pembeli_penjual_id,
                'gambar'             => $barang->gambar,
                'urutan'             => 0,
                'created_at'         => now(),
                'updated_at'         => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gambar_barang');
    }
};
