<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PenjualPembeli extends Model
{
    protected $table = 'pembeli_penjual';
    protected $primaryKey = 'pembeli_penjual_id';
    protected $fillable = [
        'user_id',
        'nama_barang',
        'kategori_barang',
        'harga',
        'kondisi',
        'lokasi',
        'deskripsi',
        'gambar',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Batas jumlah foto per barang.
     */
    const MAKS_FOTO = 6;

    /**
     * Semua foto barang (urut dari foto utama).
     */
    public function gambarBarang()
    {
        return $this->hasMany(GambarBarang::class, 'pembeli_penjual_id', 'pembeli_penjual_id')->orderBy('urutan')->orderBy('gambar_barang_id');
    }

    /**
     * Daftar path foto untuk ditampilkan (galeri di halaman detail).
     */
    public function daftarFoto()
    {
        $foto = $this->gambarBarang->pluck('gambar')->all();

        // Barang lama yang belum punya data di tabel gambar_barang
        if (count($foto) == 0 && $this->gambar) {
            $foto = [$this->gambar];
        }

        return $foto;
    }

    /**
     * Simpan foto-foto baru (dari input gambar[]) lalu perbarui foto utama.
     */
    public function tambahFoto($daftarFile)
    {
        $urutan = (int) $this->gambarBarang()->max('urutan');

        foreach ($daftarFile as $file) {
            $urutan++;
            $data['pembeli_penjual_id'] = $this->pembeli_penjual_id;
            $data['gambar'] = $file->store('barang', 'public');
            $data['urutan'] = $urutan;
            GambarBarang::create($data);
        }

        $this->perbaruiFotoUtama();
    }

    /**
     * Foto utama (kolom gambar) = foto pertama di galeri. Dipakai di kartu katalog & pesanan.
     */
    public function perbaruiFotoUtama()
    {
        $fotoPertama = $this->gambarBarang()->first();
        $this->gambar = $fotoPertama ? $fotoPertama->gambar : null;
        $this->save();
    }

    /**
     * Hapus semua file foto barang dari penyimpanan (dipanggil sebelum barang dihapus).
     */
    public function hapusSemuaFoto()
    {
        $semuaFoto = $this->gambarBarang->pluck('gambar')->push($this->gambar)->filter()->unique();
        foreach ($semuaFoto as $path) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Daftar kategori barang (dipakai di filter katalog).
     */
    public static function daftarKategori()
    {
        return ['Buku', 'Modul', 'Alat Tulis', 'Kalkulator', 'Perlengkapan Lab', 'Perabotan Kos', 'Laptop'];
    }
}
