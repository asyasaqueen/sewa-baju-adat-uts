<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Baju extends Model
{
    protected $table = 'baju';
    protected $fillable = ['kategori_id', 'nama', 'ukuran', 'harga_per_hari', 'stok'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function detail()
    {
        return $this->hasMany(DetailPenyewaan::class);
    }
}
