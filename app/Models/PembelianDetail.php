<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\PembelianDetailObserver;

#[ObservedBy([PembelianDetailObserver::class])]
class PembelianDetail extends Model
{
    protected $fillable = [
        'pembelian_id',
        'barang_id',
        'harga_beli',
        'qty',
        'subtotal',
    ];

    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class);
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}
