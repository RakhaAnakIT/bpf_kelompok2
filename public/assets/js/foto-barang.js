(function () {
    // File ini bisa dipanggil lebih dari sekali di satu halaman, cukup jalan sekali
    if (window.fotoBarangSiap) return;
    window.fotoBarangSiap = true;

    var BATAS_UKURAN = 2 * 1024 * 1024; // 2 MB

    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll("[data-foto-barang]").forEach(siapkanUpload);
        document.querySelectorAll("[data-galeri]").forEach(siapkanGaleri);
    });

    function siapkanUpload(kotak) {
        var maks = parseInt(kotak.dataset.maks, 10) || 6;
        var wajib = kotak.dataset.wajib === "1";
        var urlHapus = kotak.dataset.urlHapus;
        var grid = kotak.querySelector("[data-grid]");
        var tambah = kotak.querySelector("[data-tambah]");
        var pilih = kotak.querySelector("[data-pilih]");
        var kirim = kotak.querySelector("[data-kirim]");
        var pesan = kotak.querySelector("[data-pesan]");
        var sisaTeks = kotak.querySelector("[data-sisa]");
        var form = kotak.closest("form");
        var fotoBaru = []; // foto yang dipilih tapi belum diupload

        function tampilPesan(teks) {
            pesan.textContent = teks || "";
        }

        function jumlahLama() {
            return grid.querySelectorAll("[data-foto-lama]").length;
        }

        // Masukkan daftar fotoBaru ke input yang dikirim ke server
        function isiInputKirim() {
            var dt = new DataTransfer();
            fotoBaru.forEach(function (file) {
                dt.items.add(file);
            });
            kirim.files = dt.files;
        }

        function gambarUlang() {
            // hapus pratinjau lama lalu buat ulang dari daftar fotoBaru
            grid.querySelectorAll("[data-foto-baru]").forEach(function (el) {
                URL.revokeObjectURL(el.querySelector("img").src);
                el.remove();
            });

            fotoBaru.forEach(function (file, i) {
                var el = document.createElement("div");
                el.className = "foto-kotak";
                el.setAttribute("data-foto-baru", "");
                el.innerHTML =
                    '<img alt="Pratinjau foto">' +
                    '<span class="foto-label-utama">Utama</span>' +
                    '<span class="foto-label-baru">Baru</span>' +
                    '<button type="button" class="foto-hapus" aria-label="Hapus foto" title="Hapus foto">&times;</button>';
                el.querySelector("img").src = URL.createObjectURL(file);
                el.querySelector("button").addEventListener(
                    "click",
                    function () {
                        fotoBaru.splice(i, 1);
                        tampilPesan("");
                        gambarUlang();
                    },
                );
                grid.insertBefore(el, tambah);
            });

            // label "Utama" hanya di foto pertama
            var semua = grid.querySelectorAll(".foto-kotak");
            semua.forEach(function (el, i) {
                el.classList.toggle("utama", i === 0);
            });

            var total = semua.length;
            tambah.style.display = total >= maks ? "none" : "";
            sisaTeks.textContent = "(sisa " + (maks - total) + ")";
            isiInputKirim();
        }

        
        function cekGambar(file) {
            return new Promise(function (selesai) {
                var img = new Image();
                var url = URL.createObjectURL(file);
                img.onload = function () {
                    URL.revokeObjectURL(url);
                    selesai(true);
                };
                img.onerror = function () {
                    URL.revokeObjectURL(url);
                    selesai(false);
                };
                img.src = url;
            });
        }

        // Pilih foto (bisa beberapa sekaligus, bisa diulang untuk menambah)
        pilih.addEventListener("change", function () {
            var dipilih = Array.prototype.slice.call(pilih.files);
            var ditolak = [];
            pilih.value = "";

            Promise.all(dipilih.map(cekGambar)).then(function (hasil) {
                dipilih.forEach(function (file, i) {
                    if (jumlahLama() + fotoBaru.length >= maks) {
                        ditolak.push("Maksimal " + maks + " foto per barang.");
                    } else if (file.type.indexOf("image/") !== 0 || !hasil[i]) {
                        ditolak.push('"' + file.name + '" bukan gambar.');
                    } else if (file.size > BATAS_UKURAN) {
                        ditolak.push('"' + file.name + '" lebih dari 2 MB.');
                    } else {
                        fotoBaru.push(file);
                    }
                });
                tampilPesan(
                    ditolak
                        .filter(function (t, i, a) {
                            return a.indexOf(t) === i;
                        })
                        .join(" "),
                );
                gambarUlang();
            });
        });

        // Hapus foto yang sudah tersimpan (halaman Edit): langsung terhapus tanpa reload
        grid.querySelectorAll("[data-hapus-lama]").forEach(function (tombol) {
            tombol.addEventListener("click", function () {
                var el = tombol.closest("[data-foto-lama]");
                if (!confirm("Hapus foto ini?")) return;

                var data = new FormData();
                data.append("_method", "DELETE");
                data.append(
                    "_token",
                    form.querySelector('input[name="_token"]').value,
                );

                tombol.disabled = true;
                fetch(urlHapus + "/" + el.dataset.id, {
                    method: "POST",
                    body: data,
                    headers: {
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                    },
                })
                    .then(function (res) {
                        return res.json().then(function (json) {
                            return { ok: res.ok, json: json };
                        });
                    })
                    .then(function (hasil) {
                        tombol.disabled = false;
                        if (!hasil.ok) {
                            tampilPesan(
                                hasil.json.pesan || "Foto gagal dihapus.",
                            );
                            return;
                        }
                        el.remove();
                        tampilPesan("");
                        gambarUlang();
                    })
                    .catch(function () {
                        tombol.disabled = false;
                        tampilPesan("Foto gagal dihapus. Coba lagi.");
                    });
            });
        });

        // Jual Barang: minimal 1 foto sebelum dikirim
        form.addEventListener("submit", function (e) {
            if (wajib && jumlahLama() + fotoBaru.length === 0) {
                e.preventDefault();
                tampilPesan("Minimal 1 foto barang wajib diunggah.");
                kotak.scrollIntoView({ behavior: "smooth", block: "center" });
            }
        });

        gambarUlang();
    }

    // ==================== 2. GALERI / SLIDE ====================
    function siapkanGaleri(galeri) {
        var track = galeri.querySelector("[data-track]");
        var slides = track.children;
        var jumlah = slides.length;
        if (jumlah < 2) return;

        var hitung = galeri.querySelector("[data-hitung]");
        var penanda = galeri.querySelectorAll("[data-ke]");
        var aktif = 0;

        function keSlide(i) {
            i = Math.max(0, Math.min(jumlah - 1, i));
            tandai(i);
            track.scrollTo({ left: i * track.clientWidth, behavior: "smooth" });
        }

        function tandai(i) {
            aktif = i;
            hitung.textContent = i + 1 + " / " + jumlah;
            penanda.forEach(function (el) {
                el.classList.toggle("aktif", parseInt(el.dataset.ke, 10) === i);
            });
        }

        // Saat digeser (jari/trackpad) -> perbarui penanda
        var tunda;
        track.addEventListener("scroll", function () {
            clearTimeout(tunda);
            tunda = setTimeout(function () {
                tandai(Math.round(track.scrollLeft / track.clientWidth));
            }, 60);
        });

        galeri
            .querySelector("[data-sebelum]")
            .addEventListener("click", function () {
                keSlide(aktif === 0 ? jumlah - 1 : aktif - 1);
            });
        galeri
            .querySelector("[data-berikut]")
            .addEventListener("click", function () {
                keSlide(aktif === jumlah - 1 ? 0 : aktif + 1);
            });
        penanda.forEach(function (el) {
            el.addEventListener("click", function () {
                keSlide(parseInt(el.dataset.ke, 10));
            });
        });

        // Tombol panah keyboard (selama tidak sedang mengetik)
        document.addEventListener("keydown", function (e) {
            var tag =
                (document.activeElement && document.activeElement.tagName) ||
                "";
            if (/INPUT|TEXTAREA|SELECT/.test(tag)) return;
            if (e.key === "ArrowLeft") keSlide(aktif - 1);
            if (e.key === "ArrowRight") keSlide(aktif + 1);
        });

        // Saat ukuran layar berubah, tetap di foto yang sama
        window.addEventListener("resize", function () {
            track.scrollLeft = aktif * track.clientWidth;
        });
    }
})();
