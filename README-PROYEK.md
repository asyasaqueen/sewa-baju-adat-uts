# Sistem Penyewaan Baju Adat Berbasis Web

Proyek UTS mata kuliah **Pengembangan Web**, Program Studi Informatika, Fakultas Ilmu Komputer, Universitas Mega Buana Palopo.
**Kelompok 10**

Sistem ini membantu butik mengelola data baju adat, stok, pelanggan, dan transaksi penyewaan secara lebih rapi, sehingga tidak lagi dicatat manual.

## Daftar Isi

1. [Anggota Kelompok](#1-anggota-kelompok)
2. [Gambaran Sistem](#2-gambaran-sistem)
3. [Kebutuhan Sistem](#3-kebutuhan-sistem)
4. [Fitur](#4-fitur)
5. [Alur Sistem](#5-alur-sistem)
6. [Rancangan Database](#6-rancangan-database)
7. [Rancangan Endpoint API](#7-rancangan-endpoint-api)
8. [Teknologi](#8-teknologi)
9. [Cara Menjalankan](#9-cara-menjalankan)
10. [Pengujian](#10-pengujian)
11. [Status Pengembangan](#11-status-pengembangan)
12. [Pengelolaan Kode dengan Git](#12-pengelolaan-kode-dengan-git)

## 1. Anggota Kelompok

| No | Nama | NIM | Bagian Pekerjaan |
|---|---|---|---|
| 1 | Nurul Aqila | IK2511028 | Analisis dan perancangan: kebutuhan sistem, alur proses, rancangan fitur, dokumentasi |
| 2 | Sephira | IK2511007 | Database dan model: migration, model Eloquent, relasi tabel |
| 3 | Elsa | IK2511008 | CRUD dan pengelolaan data: controller kategori dan produk, validasi |
| 4 | Salsabila | IK2511022 | Autentikasi dan hak akses: registrasi, login, logout, middleware, role |
| 5 | Zahra Ichma T. | IK2511061 | REST API dan pengujian: endpoint, Postman, hasil uji |

## 2. Gambaran Sistem

Ada dua jenis pengguna:

| Pengguna | Hak akses dan tanggung jawab |
|---|---|
| Admin | Login, mengelola kategori dan pakaian, memperbarui stok, melihat data pelanggan, memeriksa permintaan, mengubah status transaksi, melihat laporan |
| Pelanggan | Registrasi dan login, melihat katalog dan detail pakaian, memeriksa ketersediaan, mengajukan penyewaan, melihat riwayat dan status penyewaan |

Pelanggan memilih baju dan mengisi tanggal sewa dan pengembalian. Admin lalu memeriksa ketersediaan dan memperbarui status permintaan.

## 3. Kebutuhan Sistem

### Kebutuhan fungsional (apa yang bisa dilakukan sistem)

| Kode | Kebutuhan |
|---|---|
| F01 | Registrasi dan login pengguna |
| F02 | Membedakan akses admin dan pelanggan |
| F03 | Admin mengelola kategori (tambah, lihat, ubah, hapus) |
| F04 | Admin mengelola data pakaian: ukuran, warna, harga sewa, stok |
| F05 | Pelanggan melihat katalog dan detail pakaian |
| F06 | Pelanggan mengajukan penyewaan dengan tanggal mulai dan selesai |
| F07 | Sistem menyimpan transaksi beserta statusnya |
| F08 | Admin menerima, menolak, atau menyelesaikan permintaan |
| F09 | Sistem menyediakan endpoint API untuk operasi data |

### Kebutuhan non-fungsional (mutu sistem)

| Kode | Kebutuhan |
|---|---|
| N01 | Dikembangkan dengan Laravel dan PHP |
| N02 | Basis data menggunakan MySQL |
| N03 | Data masukan divalidasi sebelum disimpan |
| N04 | Password disimpan dalam bentuk hash |
| N05 | Endpoint yang butuh autentikasi hanya bisa diakses pengguna berwenang |
| N06 | Kode dikelola dengan Git dan GitHub |
| N07 | API diuji dengan Postman |

## 4. Fitur

| No | Fitur | Deskripsi |
|---|---|---|
| 1 | Registrasi | Pelanggan membuat akun |
| 2 | Login dan logout | Pengguna masuk dan keluar dari sistem |
| 3 | Hak akses | Membatasi fitur sesuai peran admin atau pelanggan |
| 4 | Kategori pakaian | Admin mengelola kelompok atau jenis baju adat |
| 5 | Manajemen pakaian | Admin mengelola nama, ukuran, harga, foto, dan stok |
| 6 | Katalog | Pelanggan melihat daftar dan detail pakaian |
| 7 | Permintaan sewa | Pelanggan mengisi pakaian, jumlah, dan periode sewa |
| 8 | Pengelolaan transaksi | Admin memeriksa dan memperbarui status permintaan |
| 9 | Riwayat penyewaan | Pelanggan melihat transaksi yang pernah diajukan |
| 10 | Laporan | Admin melihat rekap data penyewaan |

### Aturan validasi dan keamanan

- Email harus berformat benar dan belum dipakai akun lain.
- Tanggal pengembalian tidak boleh lebih awal dari tanggal mulai sewa.
- Jumlah barang lebih dari nol dan tidak melebihi stok.
- Total biaya dihitung dari harga sewa dan durasi.
- Pengelolaan data hanya untuk admin; pelanggan hanya melihat transaksi miliknya.

## 5. Alur Sistem

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka aplikasi di browser]
    B --> C[Pelanggan registrasi atau login<br/>Admin login dengan akun yang disediakan]
    C --> D[Sistem memeriksa identitas dan peran]
    D --> E[Pelanggan melihat katalog dan memilih pakaian]
    E --> F[Isi tanggal mulai, tanggal kembali, jumlah, catatan]
    F --> G{Data valid?}
    G -- Tidak --> F
    G -- Ya --> H[Permintaan sewa disimpan, status: menunggu]
    H --> I[Admin memeriksa permintaan dan stok]
    I --> J{Keputusan admin}
    J -- Tolak --> K[Status: ditolak]
    J -- Setujui --> L[Status: disetujui, lalu sedang disewa]
    L --> M[Baju dikembalikan, status: selesai]
    K --> N[Pelanggan melihat status di riwayat]
    M --> N
    N --> O([Selesai])
```

Status transaksi: menunggu, disetujui, ditolak, sedang disewa, selesai.

## 6. Rancangan Database

Struktur tabel yang dipakai pada database `sewa_baju_adat` (sesuai ERD):

| Tabel | Kolom utama | Keterangan |
|---|---|---|
| users | id, name, email, password | Akun pengguna |
| categories | id, name | Kategori pakaian |
| costumes | id, name, category_id (FK), size, price_per_day, stock, image | Data baju adat |
| customers | id, name, phone, address | Data pelanggan |
| rentals | id, customer_id (FK), costume_id (FK), rent_date, return_date, total_price, status | Transaksi penyewaan |
| personal_access_tokens | id, tokenable, token, abilities | Token login API (Sanctum) |

Tabel bawaan Laravel: sessions, cache, jobs, migrations, password_reset_tokens.

```mermaid
erDiagram
    categories ||--o{ costumes : "punya banyak"
    customers ||--o{ rentals : "melakukan"
    costumes ||--o{ rentals : "disewa dalam"
    users ||--o{ personal_access_tokens : "memiliki"
```

Catatan: penghapusan data master harus memperhatikan transaksi yang sudah tercatat agar riwayat penyewaan tidak hilang.

## 7. Rancangan Endpoint API

| Metode | Endpoint | Fungsi |
|---|---|---|
| POST | /api/register | Mendaftarkan pelanggan |
| POST | /api/login | Autentikasi |
| POST | /api/logout | Mengakhiri sesi atau token |
| GET | /api/categories | Menampilkan kategori |
| POST | /api/categories | Menambah kategori (admin) |
| GET | /api/products | Menampilkan katalog pakaian |
| POST | /api/products | Menambah pakaian (admin) |
| GET | /api/products/{id} | Detail pakaian |
| PUT/PATCH | /api/products/{id} | Mengubah pakaian (admin) |
| DELETE | /api/products/{id} | Menghapus pakaian (admin) |
| POST | /api/rentals | Mengajukan penyewaan (pelanggan) |
| GET | /api/rentals | Menampilkan transaksi sesuai hak akses |
| PATCH | /api/rentals/{id}/status | Memperbarui status transaksi (admin) |

Daftar ini adalah rancangan. Endpoint yang benar-benar tersedia mengikuti `routes/api.php`.

Contoh respons `GET /api/rentals` (sudah diuji di Postman, status 200 OK):

```json
{
  "status": "success",
  "message": "Data penyewaan ditemukan",
  "data": [
    {
      "penyewaan_id": "PSW-0012",
      "nama": "Nisa",
      "baju_adat": "Baju Adat Bugis",
      "durasi": "3 hari",
      "total": "150000"
    }
  ]
}
```

## 8. Teknologi

| Teknologi | Kegunaan |
|---|---|
| Laravel 12 | Framework backend |
| PHP 8.2+ | Bahasa pemrograman sisi server |
| MySQL | Penyimpanan data |
| Laravel Sanctum | Autentikasi token API |
| Vue 3 dan Bootstrap 5.3 | Tampilan antarmuka (dashboard) |
| Composer dan npm | Pengelola paket PHP dan JavaScript |
| Postman | Menguji endpoint API |
| Git dan GitHub | Pengelolaan versi dan kolaborasi |
| Visual Studio Code | Editor kode |

## 9. Cara Menjalankan

Syarat: PHP 8.2+, Composer, Node.js, MySQL (XAMPP atau Laragon), Git.

```powershell
git clone https://github.com/sephira238-web/project-uts-kelompok-10.git
cd project-uts-kelompok-10
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Buka file `.env`, lalu sesuaikan koneksi database:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sewa_baju_adat
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `sewa_baju_adat` di phpMyAdmin, lalu:

```powershell
php artisan migrate
```

Jalankan di dua terminal:

```powershell
php artisan serve
```

```powershell
npm run dev
```

Buka `http://127.0.0.1:8000`.

## 10. Pengujian

Pengujian API menggunakan Postman. Kolom hasil aktual diisi setelah pengujian benar-benar dilakukan.

| No | Skenario | Hasil yang diharapkan | Hasil aktual |
|---|---|---|---|
| 1 | Registrasi dengan data valid | Akun pelanggan tersimpan | Diisi setelah pengujian |
| 2 | Login dengan akun valid | Pengguna terautentikasi | Diisi setelah pengujian |
| 3 | Login dengan password salah | Sistem menolak | Diisi setelah pengujian |
| 4 | Admin menambah produk | Data tersimpan | Diisi setelah pengujian |
| 5 | Admin mengubah produk | Perubahan tersimpan | Diisi setelah pengujian |
| 6 | Admin menghapus produk | Data terhapus sesuai aturan relasi | Diisi setelah pengujian |
| 7 | Pelanggan mengajukan sewa | Tersimpan jika data valid dan stok ada | Diisi setelah pengujian |
| 8 | Pelanggan mengakses fungsi admin | Akses ditolak | Diisi setelah pengujian |
| 9 | Input tanggal tidak valid | Muncul pesan validasi | Diisi setelah pengujian |

## 11. Status Pengembangan

Centang setelah fitur benar-benar selesai dan diuji.

- [x] Struktur proyek Laravel dibuat dan bisa dijalankan
- [x] Koneksi MySQL dikonfigurasi (database `sewa_baju_adat`)
- [x] Migration dan tabel utama dibuat
- [x] Halaman penyewaan dan data baju (tambah, edit, hapus) tampil
- [x] Endpoint `GET /api/rentals` diuji di Postman
- [ ] CRUD kategori dan pakaian lengkap
- [ ] Autentikasi dan pembagian role admin dan pelanggan
- [ ] Seluruh endpoint API diuji di Postman
- [ ] Laporan penyewaan

## 12. Pengelolaan Kode dengan Git

- Setiap anggota bekerja di branch masing-masing.
- Gunakan pesan commit yang jelas.
- Gabungkan perubahan lewat pull request setelah diperiksa bersama.
- Jangan unggah file `.env`, folder `vendor`, dan folder `node_modules`.
