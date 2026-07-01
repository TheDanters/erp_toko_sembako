<?php

namespace App\Filament\Widgets;

use App\Models\Barang;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class StokMenipisWidget extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    
    protected static ?string $heading = 'Peringatan Stok Menipis';

    public static function canView(): bool
    {
        return auth()->user()->hasRole(['super_admin', 'pemilik', 'admin_gudang']);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Barang::query()->where('stok', '<', 10)->orderBy('stok', 'asc')
            )
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama Barang')
                    ->searchable(),
                TextColumn::make('kategori.nama')
                    ->label('Kategori'),
                TextColumn::make('stok')
                    ->label('Sisa Stok')
                    ->numeric()
                    ->color(fn (int $state): string => $state === 0 ? 'danger' : 'warning')
                    ->sortable(),
            ])
            ->paginated([5, 10, 25]);
    }
}
