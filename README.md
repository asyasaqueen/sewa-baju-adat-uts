# Sistem Penyewaan Baju Adat (Laravel)

## Cara menjalankan
1. composer install
2. Copy-Item .env.example .env
3. Di .env isi: DB_CONNECTION=mysql, DB_DATABASE=sewa_baju_adat, DB_USERNAME=root
4. php artisan key:generate
5. php artisan migrate --seed
6. php artisan serve

Reset data uji (menghapus semua isi database): php artisan migrate:fresh --seed

## Akun uji (dummy)
- admin@example.com / password123
- penyewa@example.com / password123

## API
Login: POST /api/login, lalu kirim header Authorization: Bearer <token>.
Daftar endpoint: php artisan route:list --path=api

## Aturan bisnis
- Stok harus cukup, dan berkurang saat disewa
- Total = harga per hari x jumlah x lama hari
- Denda Rp20.000 per hari terlambat (per nota)

## Dokumen
Lihat folder docs: ERD, Postman Collection, logbook, catatan AI.
