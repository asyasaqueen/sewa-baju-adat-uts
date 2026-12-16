<?php

namespace App\Http\Controllers;

use App\Models\Baju;
use App\Models\Kategori;
use App\Models\Penyewaan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BajuController extends Controller
{
    private function aturan(string $wajib): array
    {
        return [
            'kategori_id' => "$wajib|exists:kategori,id",
            'nama' => "$wajib|string|max:100",
            'ukuran' => "$wajib|string|max:10",
            'harga_per_hari' => "$wajib|integer|min:1000|max:10000000",
            'stok' => "$wajib|integer|min:0|max:1000",
        ];
    }

    public function index()
    {
        return Baju::with('kategori')->get();
    }

    public function show(Baju $baju)
    {
        return $baju->load('kategori');
    }

    public function store(Request $request)
    {
        return response()->json(Baju::create($request->validate($this->aturan('required'))), 201);
    }

    public function update(Request $request, Baju $baju)
    {
        $baju->update($request->validate($this->aturan('sometimes')));

        return $baju;
    }

    public function destroy(Baju $baju)
    {
        if ($baju->detail()->exists()) {
            return response()->json(['message' => 'Baju punya riwayat sewa.'], 409);
        }
        $baju->delete();

        return response()->noContent();
    }
}
