<?php

namespace App\Observers;

use App\Models\PenjualanDetail;

class PenjualanDetailObserver
{
    /**
     * Handle the PenjualanDetail "created" event.
     */
    public function created(PenjualanDetail $penjualanDetail): void
    {
        $barang = $penjualanDetail->barang;
        if ($barang) {
            $barang->stok -= $penjualanDetail->qty;
            $barang->save();
        }
    }

    /**
     * Handle the PenjualanDetail "updated" event.
     */
    public function updated(PenjualanDetail $penjualanDetail): void
    {
        if ($penjualanDetail->isDirty('barang_id')) {
            // Restore stock of old product
            $oldBarangId = $penjualanDetail->getOriginal('barang_id');
            $oldQty = $penjualanDetail->getOriginal('qty');
            $oldBarang = \App\Models\Barang::find($oldBarangId);
            if ($oldBarang) {
                $oldBarang->stok += $oldQty;
                $oldBarang->save();
            }

            // Deduct stock of new product
            $newBarang = $penjualanDetail->barang;
            if ($newBarang) {
                $newBarang->stok -= $penjualanDetail->qty;
                $newBarang->save();
            }
        } elseif ($penjualanDetail->isDirty('qty')) {
            $barang = $penjualanDetail->barang;
            if ($barang) {
                // Return old qty
                $barang->stok += $penjualanDetail->getOriginal('qty');
                // Subtract new qty
                $barang->stok -= $penjualanDetail->qty;
                $barang->save();
            }
        }
    }

    /**
     * Handle the PenjualanDetail "deleted" event.
     */
    public function deleted(PenjualanDetail $penjualanDetail): void
    {
        $barang = $penjualanDetail->barang;
        if ($barang) {
            $barang->stok += $penjualanDetail->qty;
            $barang->save();
        }
    }

    /**
     * Handle the PenjualanDetail "restored" event.
     */
    public function restored(PenjualanDetail $penjualanDetail): void
    {
        //
    }

    /**
     * Handle the PenjualanDetail "force deleted" event.
     */
    public function forceDeleted(PenjualanDetail $penjualanDetail): void
    {
        //
    }
}
