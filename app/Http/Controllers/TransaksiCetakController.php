<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Pembelian;
use Illuminate\Http\Request;

class TransaksiCetakController extends Controller
{
    public function cetakPenjualan($id)
    {
        $penjualan = Penjualan::with('details.barang')->findOrFail($id);
        return view('cetak.cetak-penjualan', compact('penjualan'));
    }

    public function cetakPembelian($id)
    {
        $pembelian = Pembelian::with(['details.barang', 'supplier'])->findOrFail($id);
        return view('cetak.cetak-pembelian', compact('pembelian'));
    }

    public function cetakLaporan(Request $request)
    {
        $startDate = $request->query('mulai', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->query('selesai', now()->format('Y-m-d'));

        $penjualans = Penjualan::whereBetween('tanggal', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->latest('tanggal')
            ->get();

        $pembelians = Pembelian::with('supplier')->whereBetween('tanggal', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->latest('tanggal')
            ->get();

        $totalPenjualan = $penjualans->sum('total_harga');
        $totalPembelian = $pembelians->sum('total_harga');
        $labaKotor = $totalPenjualan - $totalPembelian;

        return view('cetak.cetak-laporan', compact(
            'penjualans', 'pembelians', 'totalPenjualan', 'totalPembelian', 'labaKotor', 'startDate', 'endDate'
        ));
    }
}
