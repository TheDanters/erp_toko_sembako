<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Penjualan;
use App\Models\Pembelian;
use App\Models\Barang;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    public static function canView(): bool
    {
        return auth()->user()->hasRole(['super_admin', 'pemilik']);
    }

    protected function getStats(): array
    {
        $totalPenjualan = Penjualan::sum('total_harga');
        $totalPembelian = Pembelian::sum('total_harga');
        $totalBarang = Barang::count();
        $labaKotor = $totalPenjualan - $totalPembelian;
        $trxHariIni = Penjualan::whereDate('tanggal', today())->count();

        return [
            Stat::make('Total Pendapatan (Penjualan)', 'Rp ' . number_format($totalPenjualan, 2, ',', '.'))
                ->description('Seluruh penjualan kasir')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            
            Stat::make('Total Pengeluaran (Pembelian)', 'Rp ' . number_format($totalPembelian, 2, ',', '.'))
                ->description('Seluruh belanja restock gudang')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),

            Stat::make('Estimasi Laba Kotor', 'Rp ' . number_format($labaKotor, 2, ',', '.'))
                ->description('Total Pendapatan - Pengeluaran')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color($labaKotor >= 0 ? 'success' : 'danger'),
                
            Stat::make('Total Varian Barang', $totalBarang)
                ->description('Macam barang terdaftar')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),

            Stat::make('Transaksi Hari Ini', $trxHariIni . ' Transaksi')
                ->description('Jumlah penjualan hari ini')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),
        ];
    }
}
