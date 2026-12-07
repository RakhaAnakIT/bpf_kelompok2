{{--
    Kotak upload foto barang (dipakai di Jual Barang & Edit Barang).
    Variabel:
    - $fotoLama : foto yang sudah tersimpan (kosong saat Jual Barang)
    - $wajib    : true = minimal 1 foto harus dipilih sebelum kirim (Jual Barang)
--}}
@php
    $fotoLama = $fotoLama ?? collect();
    $wajib = $wajib ?? false;
    $maks = \App\Models\PenjualPembeli::MAKS_FOTO;
@endphp

<div class="space-y-2" data-foto-barang data-maks="{{ $maks }}" data-wajib="{{ $wajib ? 1 : 0 }}"
    data-url-hapus="{{ url('foto-barang') }}">
    <label class="text-sm font-medium text-foreground">Foto Barang</label>
    <p class="text-xs text-muted-foreground">
        Maksimal {{ $maks }} foto, masing-masing maks. 2 MB. Foto pertama menjadi foto utama.
    </p>

    <div class="foto-grid" data-grid>
        {{-- Foto yang sudah tersimpan (halaman Edit) --}}
        @foreach ($fotoLama as $foto)
            <div class="foto-kotak" data-foto-lama data-id="{{ $foto->gambar_barang_id }}">
                <img src="{{ asset('storage/' . $foto->gambar) }}" alt="Foto barang"
                    onerror="this.onerror=null;this.src='{{ asset('assets/img/NoImage.jpg') }}'">
                <span class="foto-label-utama">Utama</span>
                <button type="button" class="foto-hapus" data-hapus-lama aria-label="Hapus foto" title="Hapus foto">&times;</button>
            </div>
        @endforeach

        {{-- Kotak tambah foto --}}
        <label class="foto-tambah" data-tambah>
            <input type="file" accept="image/*" multiple data-pilih>
            <span class="foto-tambah-ikon">+</span>
            <span>Tambah foto</span>
            <span class="foto-tambah-sisa" data-sisa></span>
        </label>
    </div>

    {{-- Input yang benar-benar dikirim ke server (diisi otomatis oleh JavaScript) --}}
    <input type="file" name="gambar[]" multiple data-kirim class="foto-input-tersembunyi" tabindex="-1" aria-hidden="true">

    <p class="foto-pesan" data-pesan></p>
</div>

<script src="{{ asset('assets/js/foto-barang.js') }}"></script>
