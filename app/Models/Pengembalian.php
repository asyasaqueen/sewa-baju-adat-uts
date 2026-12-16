<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';
    protected $fillable = ['penyewaan_id', 'tanggal_kembali', 'denda'];

    public function penyewaan()
    {
        return $this->belongsTo(Penyewaan::class);
    }
}
