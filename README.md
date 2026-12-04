
# 🌿 TouchGrass!

TouchGrass adalah aplikasi web untuk mencatat, mengelola, dan merencanakan kunjungan ke tempat wisata alam.

Aplikasi ini membantu pengguna menyimpan wishlist destinasi, mencatat tempat yang sudah dikunjungi, serta mempersiapkan barang bawaan perjalanan.

## Deskripsi Aplikasi

TouchGrass dikembangkan untuk mengatasi masalah pencatatan tempat wisata yang tersebar di berbagai media seperti catatan ponsel, screenshot, dan chat.

Melalui aplikasi ini, pengguna dapat mengelola daftar destinasi wisata alam dalam satu tempat, mengelompokkan destinasi berdasarkan kategori, mencatat pengalaman kunjungan, dan membuat checklist perlengkapan perjalanan.

## Fitur Utama

- **Authentication:** Registrasi, login, dan logout pengguna.
- **Kategori Wisata:** Mengelola kategori tempat wisata alam.
- **Tempat Wisata:** Menambah, melihat, mengubah, dan menghapus data tempat wisata.
- **Wishlist:** Menyimpan daftar tempat wisata yang ingin dikunjungi.
- **Kunjungan:** Mencatat tanggal kunjungan, rating, dan catatan perjalanan.
- **Barang Bawaan:** Mengelola checklist perlengkapan untuk perjalanan.
- **Dashboard:** Menampilkan ringkasan jumlah tempat wisata, wishlist, tempat yang sudah dikunjungi, dan estimasi biaya wishlist.

## Teknologi yang Digunakan

- Laravel 13
- PHP 8.4+
- MySQL / MariaDB
- Laravel Breeze (Blade Authentication)
- Bootstrap 5
- JavaScript
- Node.js dan NPM

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki:

- PHP minimal 8.4.1 beserta ekstensi yang dibutuhkan Laravel.
- Composer
- Node.js dan NPM
- MySQL atau MariaDB
- Git

## Cara Instalasi

### 1. Clone Repository

```bash
git clone URL_REPOSITORY
cd touchgrass
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env` menggunakan perintah:

```cmd
copy .env.example .env
```

### 4. Buat Database

Buat database dengan nama `touchgrass` melalui phpMyAdmin atau MySQL.

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=touchgrass
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password berdasarkan konfigurasi MySQL lokal.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Jalankan Migration

```bash
php artisan migrate
```

Jika seeder sudah tersedia dan siap digunakan, jalankan:

```bash
php artisan migrate --seed
```

### 7. Build Frontend

```bash
npm run build
```

## Cara Menjalankan Aplikasi

Jalankan server Laravel menggunakan perintah:

```bash
php artisan serve
```

Kemudian buka browser dan akses alamat berikut:

```text
http://127.0.0.1:8000
```

## Struktur Database

Aplikasi menggunakan lima tabel utama:

| Tabel | Keterangan |
|---|---|
| users | Menyimpan data pengguna |
| categories | Menyimpan kategori wisata alam |
| places | Menyimpan data tempat wisata |
| visits | Menyimpan catatan kunjungan |
| packing_items | Menyimpan daftar barang bawaan |

### Relasi Antar Tabel

- User memiliki banyak Place.
- Category memiliki banyak Place.
- Place memiliki satu Category.
- Place memiliki banyak Visit.
- Place memiliki banyak Packing Item.

## Anggota Kelompok

| No. | Nama | NIM | Kelas |
|---|---|---|---|
| 1 | Servita Irna Dwi Hidayanti | 10124020 | IF-1 |
| 2 | Khansa Noor Jeihan Kareira | 10124046 | IF-1 |

## Riwayat Versi

- **1.0** — Rilis awal aplikasi TouchGrass.

## Lisensi

Aplikasi ini dikembangkan untuk memenuhi tugas akademik mata kuliah Penerapan Teknologi Internet dosen pengampu Donny Reza, M.Kom menggunakan Laravel.