# MARKETPCR — Platform Marketplace Mahasiswa PCR

Aplikasi web marketplace kampus berbasis Laravel untuk jual beli barang antar mahasiswa Politeknik Caltex Riau.

## Tim Pengembang (Kelompok 2)
- **M. Rakha Filza Ramadhan** (`rakha25ti@mahasiswa.pcr.ac.id`)
- **Dimas Arif Wibowo** (`dimas25ti@mahasiswa.pcr.ac.id`)
- **Daniel Endru** (`daniel25ti@mahasiswa.pcr.ac.id`)

## Fitur Utama
- **Manajemen Akun & Peran:** Registrasi dan login mahasiswa serta panel khusus Admin/Superadmin.
- **Katalog & Pencarian Barang:** Daftar produk, filter kategori/harga, serta halaman detail barang.
- **Transaksi & Pesanan:** Pemesanan barang, pemantauan pesanan masuk/keluar, dan notifikasi real-time.
- **Profil & Ulasan:** Pengelolaan profil pengguna serta sistem rating transaksi.

## Cara Menjalankan di Lokal (Laragon)
1. Clone repositori ini ke dalam folder `C:\laragon\www\`:
   ```bash
   git clone https://github.com/RakhaAnakIT/bpf_kelompok2.git
   cd bpf_kelompok2
   ```
2. Install dependency PHP:
   ```bash
   composer install
   ```
3. Salin file konfigurasi lalu buat app key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL bernama `kelompok2` (lewat HeidiSQL/phpMyAdmin Laragon), lalu ubah bagian database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kelompok2
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Buat tabel dan akun admin:
   ```bash
   php artisan migrate --seed
   ```
6. Hubungkan folder upload foto (foto barang & foto profil):
   ```bash
   php artisan storage:link
   ```
7. Jalankan website:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.

## Akun & Halaman Penting
| Halaman | Alamat | Keterangan |
|---|---|---|
| Beranda | `/marketpcr` | Katalog barang (bisa dibuka tanpa login) |
| Daftar / Masuk | `/daftar`, `/masuk` | Mahasiswa masuk dengan NIM + password |
| Panel Admin | `/admin/masuk` | Admin masuk cukup dengan password (default dari seeder: `admin12345`) |

> Segera ganti password admin bawaan sebelum website dipakai sungguhan.

## Teknologi
- Laravel 13, PHP 8.3, MySQL
- Template tampilan BloomShop oleh Bloomtpl (didistribusikan ThemeWagon, lisensi MIT)
