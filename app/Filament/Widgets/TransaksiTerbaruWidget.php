<?php

namespace App\Filament\Widgets;

use App\Models\Penjualan;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class TransaksiTerbaruWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    
    protected static ?string $heading = 'Transaksi Penjualan Terbaru';

    public static function canView(): bool
    {
        return auth()->user()->hasRole(['super_admin', 'pemilik', 'kasir']);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Penjualan::query()->latest('tanggal')
            )
            ->columns([
                TextColumn::make('no_transaksi')
                    ->label('No. Transaksi')
                    ->searchable(),
                TextColumn::make('tanggal')
                    ->label('Tanggal & Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('total_harga')
                    ->label('Total Transaksi')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(30),
            ])
            ->paginated(false)
            ->defaultSort('tanggal', 'desc');
    }
}
