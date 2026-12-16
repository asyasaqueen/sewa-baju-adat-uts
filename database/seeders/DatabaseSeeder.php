<?php

namespace Database\Seeders;

use App\Models\Baju;
use App\Models\Kategori;
use App\Models\Penyewaan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin Butik', 'password' => 'password123']
        );
        $admin->forceFill(['role' => 'admin'])->save();

        $penyewa = User::updateOrCreate(
            ['email' => 'penyewa@example.com'],
            ['name' => 'Penyewa Contoh', 'password' => 'password123']
        );
        $penyewa->forceFill(['role' => 'penyewa'])->save();

        $bugis = Kategori::firstOrCreate(['nama' => 'Bugis']);
        $toraja = Kategori::firstOrCreate(['nama' => 'Toraja']);

        $bodo = Baju::updateOrCreate(
            ['nama' => 'Baju Bodo', 'ukuran' => 'M'],
            ['kategori_id' => $bugis->id, 'harga_per_hari' => 75000, 'stok' => 5]
        );
        Baju::updateOrCreate(
            ['nama' => 'Baju Pokko', 'ukuran' => 'L'],
            ['kategori_id' => $toraja->id, 'harga_per_hari' => 80000, 'stok' => 3]
        );

        $sewa = Penyewaan::updateOrCreate(
            ['user_id' => $penyewa->id, 'tanggal_sewa' => '2026-12-01'],
            ['tanggal_harus_kembali' => '2026-12-03', 'total_harga' => 150000, 'status' => 'dikembalikan']
        );

        $sewa->detail()->updateOrCreate(
            ['baju_id' => $bodo->id],
            ['jumlah' => 1, 'subtotal' => 150000]
        );

        $sewa->pengembalian()->updateOrCreate(
            [],
            ['tanggal_kembali' => '2026-12-04', 'denda' => 20000]
        );
    }
}
