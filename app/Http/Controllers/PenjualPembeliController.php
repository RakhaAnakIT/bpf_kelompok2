<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PenjualPembeli;
use App\Models\Pesanan;
use App\Models\GambarBarang;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PenjualPembeliController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        // Barang milik akun yang diblokir admin tidak ditampilkan
        $query = PenjualPembeli::latest()->whereHas('user', function ($q) {
            $q->whereNull('diblokir_pada')
                ->whereNull('hapus_akun')
                ->whereIn('role', ['penjual', 'penjual_pembeli']); // pemilik yang sudah ganti role jadi Pembeli disembunyikan
        });

        // Barang yang sudah terjual tidak ditampilkan di katalog
        $query->where('status', '!=', 'terjual');

        if (Auth::check()) {
            $query->where('user_id', '!=', Auth::id());
        }

        if ($request->q) {
            $query->where('nama_barang', 'like', '%' . $request->q . '%');
        }

        // Filter kategori (hanya nilai yang ada di daftar kategori)
        $kategori = in_array($request->kategori, PenjualPembeli::daftarKategori()) ? $request->kategori : null;
        if ($kategori) {
            $query->where('kategori_barang', $kategori);
        }

        // Urutkan: terbaru (bawaan), termurah, atau termahal
        $urut = in_array($request->urut, ['termurah', 'termahal']) ? $request->urut : 'terbaru';
        if ($urut == 'termurah') {
            $query->reorder('harga', 'asc');
        } elseif ($urut == 'termahal') {
            $query->reorder('harga', 'desc');
        }

        $data['daftarKategori'] = PenjualPembeli::daftarKategori();
        $data['kategori']       = $kategori;
        $data['urut']           = $urut;

        $data['dataPenjualPembeli'] = $query->get();
        return view('PembeliPenjual.index', $data);
    }

    public function barangSaya()
    {
        $data['dataPenjualPembeli'] = PenjualPembeli::where('user_id', Auth::id())->latest()->get();
        return view('PembeliPenjual.barang-saya', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('PembeliPenjual.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Foto: minimal 1, maksimal 6, masing-masing harus gambar dan maks. 2 MB
        $request->validate([
            'gambar'   => 'required|array|max:' . PenjualPembeli::MAKS_FOTO,
            'gambar.*' => 'image|max:2048',
        ], [
            'gambar.required'  => 'Minimal 1 foto barang wajib diunggah.',
            'gambar.max'       => 'Maksimal ' . PenjualPembeli::MAKS_FOTO . ' foto per barang.',
            'gambar.*.image'   => 'File foto harus berupa gambar (JPG, PNG, dll).',
            'gambar.*.max'     => 'Ukuran setiap foto maksimal 2 MB.',
        ]);

        $data['user_id'] = Auth::id();
        $data['nama_barang'] = $request->nama_barang;
        $data['kategori_barang'] = $request->kategori_barang;
        $data['harga'] = $request->harga;
        $data['kondisi'] = $request->kondisi;
        $data['lokasi'] = $request->lokasi;
        $data['deskripsi'] = $request->deskripsi;

        $barang = PenjualPembeli::create($data);
        $barang->tambahFoto($request->file('gambar'));

        return redirect()->route('penjualpembeli.barangsaya')->with('success', 'Barang berhasil diunggah!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['dataPenjualPembeli'] = PenjualPembeli::with('user.ratingPenjual')->findOrFail($id);

        // Apakah user ini sedang memesan barang ini?
        $data['pesananSaya'] = Pesanan::where('barang_id', $id)
            ->where('pembeli_id', Auth::id())
            ->whereIn('status', ['menunggu', 'dijadwalkan'])
            ->first();

        return view('PembeliPenjual.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = PenjualPembeli::where('user_id', Auth::id())->findOrFail($id);

        // Barang yang sedang dipesan tidak boleh diubah/dihapus
        if ($barang->status == 'dipesan') {
            return redirect()->route('penjualpembeli.show', $id)->with('error', 'Barang sedang dipesan, tidak bisa diubah atau dihapus sampai pesanan selesai atau dibatalkan.');
        }

        $data['dataPenjualPembeli'] = $barang;
        return view('PembeliPenjual.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $barang = PenjualPembeli::where('user_id', Auth::id())->findOrFail($id);

        // Barang yang sedang dipesan tidak boleh diubah/dihapus
        if ($barang->status == 'dipesan') {
            return redirect()->route('penjualpembeli.show', $id)->with('error', 'Barang sedang dipesan, tidak bisa diubah atau dihapus sampai pesanan selesai atau dibatalkan.');
        }

        // Foto baru (opsional): masing-masing harus gambar dan maks. 2 MB
        $request->validate([
            'gambar'   => 'nullable|array',
            'gambar.*' => 'image|max:2048',
        ], [
            'gambar.required'  => 'Minimal 1 foto barang wajib diunggah.',
            'gambar.max'       => 'Maksimal ' . PenjualPembeli::MAKS_FOTO . ' foto per barang.',
            'gambar.*.image'   => 'File foto harus berupa gambar (JPG, PNG, dll).',
            'gambar.*.max'     => 'Ukuran setiap foto maksimal 2 MB.',
        ]);

        $jumlahFotoBaru = count($request->file('gambar', []));
        $jumlahFotoLama = $barang->gambarBarang()->count();

        if ($jumlahFotoLama + $jumlahFotoBaru > PenjualPembeli::MAKS_FOTO) {
            return back()->withInput()->with('error', 'Maksimal ' . PenjualPembeli::MAKS_FOTO . ' foto per barang. Sekarang sudah ada ' . $jumlahFotoLama . ' foto.');
        }
        if ($jumlahFotoLama + $jumlahFotoBaru == 0) {
            return back()->withInput()->with('error', 'Minimal 1 foto barang wajib ada.');
        }

        $barang->nama_barang = $request->nama_barang;
        $barang->kategori_barang = $request->kategori_barang;
        $barang->harga = $request->harga;
        $barang->kondisi = $request->kondisi;
        $barang->lokasi = $request->lokasi;
        $barang->deskripsi = $request->deskripsi;

        $barang->save();

        if ($jumlahFotoBaru > 0) {
            $barang->tambahFoto($request->file('gambar'));
        }
        return redirect()->route('penjualpembeli.show', $barang->pembeli_penjual_id)->with('success', 'Perubahan Data Berhasil!');
    }

    public function destroy(string $id)
    {
        $barang = PenjualPembeli::where('user_id', Auth::id())->findOrFail($id);

        // Barang yang sedang dipesan tidak boleh diubah/dihapus
        if ($barang->status == 'dipesan') {
            return redirect()->route('penjualpembeli.show', $id)->with('error', 'Barang sedang dipesan, tidak bisa diubah atau dihapus sampai pesanan selesai atau dibatalkan.');
        }

        // Barang yang sudah terjual tercatat di riwayat pembeli, jadi tidak boleh dihapus
        $pernahTerjual = Pesanan::where('barang_id', $id)->where('status', 'selesai')->exists();
        if ($pernahTerjual) {
            return redirect()->route('penjualpembeli.show', $id)->with('error', 'Barang ini sudah terjual dan tercatat di riwayat transaksi, jadi tidak bisa dihapus.');
        }

        // Hapus semua file foto barang
        $barang->hapusSemuaFoto();

        $barang->delete();
        return redirect()->route('penjualpembeli.barangsaya')->with('success', 'Data berhasil dihapus');
    }

    /**
     * Hapus 1 foto barang (tombol X di halaman Edit Barang).
     * Dipakai oleh Penjual, Penjual & Pembeli (pemilik barang), dan Admin. Dipanggil lewat JavaScript (tanpa reload).
     */
    public function hapusFoto(string $id)
    {
        $foto = GambarBarang::findOrFail($id);
        $barang = $foto->barang;
        $admin = Auth::user()->role == 'admin';

        // Hanya pemilik barang atau admin
        if (!$admin && $barang->user_id != Auth::id()) {
            abort(404);
        }

        if (!$admin && $barang->status == 'dipesan') {
            return response()->json(['pesan' => 'Barang sedang dipesan, fotonya tidak bisa diubah.'], 422);
        }

        // Minimal 1 foto harus tetap ada
        if ($barang->gambarBarang()->count() <= 1) {
            return response()->json(['pesan' => 'Minimal 1 foto. Tambahkan foto baru dulu sebelum menghapus foto ini.'], 422);
        }

        Storage::disk('public')->delete($foto->gambar);
        $foto->delete();
        $barang->perbaruiFotoUtama();

        if ($admin && $barang->user_id != Auth::id()) {
            Notifikasi::kirim($barang->user_id, 'Foto barang dihapus admin', 'Admin menghapus salah satu foto barang "' . $barang->nama_barang . '".');
        }

        return response()->json(['pesan' => 'Foto dihapus.', 'sisa' => $barang->gambarBarang()->count()]);
    }
}
