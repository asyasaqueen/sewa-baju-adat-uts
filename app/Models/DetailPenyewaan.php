<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenyewaan extends Model
{
    protected $table = 'detail_penyewaan';
    protected $fillable = ['penyewaan_id', 'baju_id', 'jumlah', 'subtotal'];

    public function penyewaan()
    {
        return $this->belongsTo(Penyewaan::class);
    }

    public function baju()
    {
        return $this->belongsTo(Baju::class);
    }
}
