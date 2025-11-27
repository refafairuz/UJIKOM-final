<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'pelanggan_id',
        'tanggal',
        'total_harga',
        'discount',
        'bayar',
        'kembalian',
        'status'
    ];

    public function detail()
    {
        return $this->hasMany(DetailPenjualan::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
}

