<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'no_transaksi',
        'tanggal',
        'total_harga',
        'uang_bayar',
        'uang_kembali',
        'keterangan',
    ];

    public function details()
    {
        return $this->hasMany(PenjualanDetail::class);
    }
}
