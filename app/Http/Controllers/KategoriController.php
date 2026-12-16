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

class KategoriController extends Controller
{
    public function index()
    {
        return Kategori::all();
    }

    public function show(Kategori $kategori)
    {
        return $kategori->load('baju');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['nama' => 'required|string|max:100|unique:kategori,nama']);

        return response()->json(Kategori::create($data), 201);
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate(['nama' => 'required|string|max:100|unique:kategori,nama,' . $kategori->id]);
        $kategori->update($data);

        return $kategori;
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->baju()->exists()) {
            return response()->json(['message' => 'Kategori masih dipakai.'], 409);
        }
        $kategori->delete();

        return response()->noContent();
    }
}
