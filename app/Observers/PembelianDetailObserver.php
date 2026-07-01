<?php

namespace App\Observers;

use App\Models\PembelianDetail;

class PembelianDetailObserver
{
    /**
     * Handle the PembelianDetail "created" event.
     */
    public function created(PembelianDetail $pembelianDetail): void
    {
        $barang = $pembelianDetail->barang;
        if ($barang) {
            $barang->stok += $pembelianDetail->qty;
            $barang->save();
        }
    }

    /**
     * Handle the PembelianDetail "updated" event.
     */
    public function updated(PembelianDetail $pembelianDetail): void
    {
        if ($pembelianDetail->isDirty('barang_id')) {
            // Revert stock increase of old product (subtract old qty)
            $oldBarangId = $pembelianDetail->getOriginal('barang_id');
            $oldQty = $pembelianDetail->getOriginal('qty');
            $oldBarang = \App\Models\Barang::find($oldBarangId);
            if ($oldBarang) {
                $oldBarang->stok -= $oldQty;
                $oldBarang->save();
            }

            // Increase stock of new product
            $newBarang = $pembelianDetail->barang;
            if ($newBarang) {
                $newBarang->stok += $pembelianDetail->qty;
                $newBarang->save();
            }
        } else {
            $barang = $pembelianDetail->barang;
            if ($barang) {
                // Revert old qty and apply new qty
                $selisih = $pembelianDetail->qty - $pembelianDetail->getOriginal('qty');
                $barang->stok += $selisih;
                $barang->save();
            }
        }
    }

    /**
     * Handle the PembelianDetail "deleted" event.
     */
    public function deleted(PembelianDetail $pembelianDetail): void
    {
        $barang = $pembelianDetail->barang;
        if ($barang) {
            $barang->stok -= $pembelianDetail->qty;
            $barang->save();
        }
    }

    /**
     * Handle the PembelianDetail "restored" event.
     */
    public function restored(PembelianDetail $pembelianDetail): void
    {
        //
    }

    /**
     * Handle the PembelianDetail "force deleted" event.
     */
    public function forceDeleted(PembelianDetail $pembelianDetail): void
    {
        //
    }
}
