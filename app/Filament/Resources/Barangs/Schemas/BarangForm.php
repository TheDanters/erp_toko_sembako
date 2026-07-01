<?php

namespace App\Filament\Resources\Barangs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class BarangForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('kode_barang')
                    ->label('Kode Barang')
                    ->required(),
                TextInput::make('nama')
                    ->label('Nama Barang')
                    ->required(),
                Select::make('kategori_id')
                    ->label('Kategori')
                    ->relationship('kategori', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('satuan')
                    ->label('Satuan')
                    ->required(),
                TextInput::make('harga_beli')
                    ->label('Harga Beli')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                TextInput::make('harga_jual')
                    ->label('Harga Jual')
                    ->required()
                    ->numeric()
                    ->minValue(0),
                TextInput::make('stok')
                    ->label('Stok Awal')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('stok_minimum')
                    ->label('Stok Minimum')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
