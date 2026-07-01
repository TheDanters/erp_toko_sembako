<?php

namespace App\Filament\Widgets;

use App\Models\Penjualan;
use Filament\Widgets\ChartWidget;

class ChartPenjualanWidget extends ChartWidget
{
    protected ?string $heading = 'Grafik Penjualan 7 Hari Terakhir';
    
    protected int | string | array $columnSpan = 'full';

    protected ?string $maxHeight = '300px';

    public static function canView(): bool
    {
        return auth()->user()->hasRole(['super_admin', 'pemilik']);
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $data = collect(range(6, 0))->mapWithKeys(function ($daysAgo) {
            $date = now()->subDays($daysAgo)->format('Y-m-d');
            $total = Penjualan::whereDate('tanggal', $date)->sum('total_harga');
            $label = now()->subDays($daysAgo)->format('d M');
            return [$label => $total];
        });

        return [
            'datasets' => [
                [
                    'label' => 'Total Penjualan (Rp)',
                    'data' => $data->values()->toArray(),
                    'backgroundColor' => '#f59e0b',
                    'borderColor' => '#d97706',
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $data->keys()->toArray(),
        ];
    }
}
