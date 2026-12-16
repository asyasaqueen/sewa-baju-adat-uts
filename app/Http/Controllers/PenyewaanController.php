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

class PenyewaanController extends Controller
{
    private function lamaHari($mulai, $selesai): int
    {
        return max(1, (int) Carbon::parse($mulai)->diffInDays(Carbon::parse($selesai)));
    }

    public function index(Request $request)
    {
        $query = Penyewaan::with('detail.baju', 'pengembalian');

        if ($request->user()->role !== 'admin') {
            $query->where('user_id', $request->user()->id);
        }

        return $query->get();
    }

    public function show(Request $request, Penyewaan $penyewaan)
    {
        abort_unless($request->user()->role === 'admin' || $penyewaan->user_id == $request->user()->id, 403);

        return $penyewaan->load('detail.baju', 'pengembalian');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal_sewa' => 'required|date|after_or_equal:today',
            'tanggal_harus_kembali' => 'required|date|after:tanggal_sewa',
            'items' => 'required|array|min:1',
            'items.*.baju_id' => 'required|distinct|exists:baju,id',
            'items.*.jumlah' => 'required|integer|min:1|max:100',
        ]);

        $sewa = DB::transaction(function () use ($data, $request) {
            $hari = $this->lamaHari($data['tanggal_sewa'], $data['tanggal_harus_kembali']);
            $sewa = Penyewaan::create([
                'user_id' => $request->user()->id,
                'tanggal_sewa' => $data['tanggal_sewa'],
                'tanggal_harus_kembali' => $data['tanggal_harus_kembali'],
            ]);
            $total = 0;

            foreach ($data['items'] as $item) {
                $baju = Baju::lockForUpdate()->findOrFail($item['baju_id']);
                abort_if($baju->stok < $item['jumlah'], 422, "Stok {$baju->nama} tidak cukup.");

                $subtotal = $baju->harga_per_hari * $item['jumlah'] * $hari;
                $sewa->detail()->create(['baju_id' => $baju->id, 'jumlah' => $item['jumlah'], 'subtotal' => $subtotal]);
                $baju->decrement('stok', $item['jumlah']);
                $total += $subtotal;
            }

            $sewa->update(['total_harga' => $total]);

            return $sewa;
        });

        return response()->json($sewa->load('detail'), 201);
    }

    public function update(Request $request, Penyewaan $penyewaan)
    {
        abort_if($penyewaan->status !== 'dipinjam', 422, 'Sewa sudah selesai.');

        $data = $request->validate([
            'tanggal_harus_kembali' => 'required|date|after:' . $penyewaan->tanggal_sewa,
        ]);
        $hari = $this->lamaHari($penyewaan->tanggal_sewa, $data['tanggal_harus_kembali']);

        DB::transaction(function () use ($penyewaan, $data, $hari) {
            $total = 0;
            foreach ($penyewaan->detail()->with('baju')->get() as $d) {
                $d->update(['subtotal' => $d->baju->harga_per_hari * $d->jumlah * $hari]);
                $total += $d->subtotal;
            }
            $penyewaan->update($data + ['total_harga' => $total]);
        });

        return $penyewaan->load('detail');
    }

    public function destroy(Penyewaan $penyewaan)
    {
        DB::transaction(function () use ($penyewaan) {
            $sewa = Penyewaan::lockForUpdate()->findOrFail($penyewaan->id);

            if ($sewa->status === 'dipinjam') {
                foreach ($sewa->detail as $d) {
                    $d->baju()->increment('stok', $d->jumlah);
                }
            }
            $sewa->delete();
        });

        return response()->noContent();
    }

    public function kembali(Request $request, Penyewaan $penyewaan)
    {
        $data = $request->validate(['tanggal_kembali' => 'required|date|after_or_equal:' . $penyewaan->tanggal_sewa]);

        $hasil = DB::transaction(function () use ($penyewaan, $data) {
            $sewa = Penyewaan::lockForUpdate()->findOrFail($penyewaan->id);
            abort_if($sewa->status !== 'dipinjam', 422, 'Sudah dikembalikan.');

            $batas = Carbon::parse($sewa->tanggal_harus_kembali);
            $kembali = Carbon::parse($data['tanggal_kembali']);
            $telat = $kembali->gt($batas) ? (int) $batas->diffInDays($kembali) : 0;

            foreach ($sewa->detail as $d) {
                $d->baju()->increment('stok', $d->jumlah);
            }
            $sewa->update(['status' => 'dikembalikan']);

            return $sewa->pengembalian()->create($data + ['denda' => $telat * 20000]);
        });

        return response()->json($hasil, 201);
    }
}
