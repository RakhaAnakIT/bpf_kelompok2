{{--
    Galeri foto di halaman Detail Barang. Lebih dari 1 foto = bisa digeser (slide).
    Variabel: $barang (data barang)
--}}
@php
    $daftarFoto = $barang->daftarFoto();
    $jumlahFoto = count($daftarFoto);
@endphp

<div class="galeri" data-galeri>
    <div class="galeri-bingkai">
        <div class="galeri-track" data-track>
            @forelse ($daftarFoto as $path)
                <div class="galeri-slide">
                    <img src="{{ asset('storage/' . $path) }}" alt="{{ $barang->nama_barang }} - foto {{ $loop->iteration }}"
                        onerror="this.onerror=null;this.src='{{ asset('assets/img/NoImage.jpg') }}'">
                </div>
            @empty
                <div class="galeri-slide">
                    <img src="{{ asset('assets/img/NoImage.jpg') }}" alt="{{ $barang->nama_barang }}">
                </div>
            @endforelse
        </div>

        @if ($jumlahFoto > 1)
            <button type="button" class="galeri-panah galeri-kiri" data-sebelum aria-label="Foto sebelumnya">&#8249;</button>
            <button type="button" class="galeri-panah galeri-kanan" data-berikut aria-label="Foto berikutnya">&#8250;</button>
            <span class="galeri-hitung" data-hitung>1 / {{ $jumlahFoto }}</span>
        @endif
    </div>

    @if ($jumlahFoto > 1)
        <div class="galeri-titik">
            @foreach ($daftarFoto as $path)
                <button type="button" class="{{ $loop->first ? 'aktif' : '' }}" data-ke="{{ $loop->index }}" aria-label="Foto {{ $loop->iteration }}"></button>
            @endforeach
        </div>
        <div class="galeri-thumb">
            @foreach ($daftarFoto as $path)
                <button type="button" class="{{ $loop->first ? 'aktif' : '' }}" data-ke="{{ $loop->index }}" aria-label="Lihat foto {{ $loop->iteration }}">
                    <img src="{{ asset('storage/' . $path) }}" alt="" onerror="this.onerror=null;this.src='{{ asset('assets/img/NoImage.jpg') }}'">
                </button>
            @endforeach
        </div>
    @endif
</div>

<script src="{{ asset('assets/js/foto-barang.js') }}"></script>
