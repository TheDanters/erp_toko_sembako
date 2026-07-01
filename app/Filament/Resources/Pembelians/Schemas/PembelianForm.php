<?php

namespace App\Filament\Resources\Pembelians\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use App\Models\Barang;
use Filament\Schemas\Schema;

class PembelianForm
{
    public static function configure(Schema $schema): Schema
    {
        $updateTotal = function (Get $get, Set $set) {
            $details = $get('../../details');
            $total = 0;
            if (is_array($details)) {
                foreach ($details as $item) {
                    $qty = floatval($item['qty'] ?? 0);
                    $harga = floatval($item['harga_beli'] ?? 0);
                    $total += ($qty * $harga);
                }
            }
            $set('../../total_harga', $total);
        };

        return $schema
            ->components([
                TextInput::make('no_transaksi')
                    ->label('No. Transaksi / Faktur')
                    ->default(fn () => 'TRX-' . time())
                    ->readOnly()
                    ->required(),
                DatePicker::make('tanggal')
                    ->label('Tanggal Pembelian')
                    ->default(now())
                    ->required(),
                Select::make('supplier_id')
                    ->label('Pilih Supplier')
                    ->relationship('supplier', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('total_harga')
                    ->label('Total Harga')
                    ->prefix('Rp')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->readOnly(),
                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->columnSpanFull(),

                Repeater::make('details')
                    ->label('Item Pembelian / Detail Restock')
                    ->relationship()
                    ->schema([
                        Select::make('barang_id')
                            ->label('Nama Barang')
                            ->relationship('barang', 'nama')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, Set $set, Get $get) use ($updateTotal) {
                                if ($state) {
                                    $barang = Barang::find($state);
                                    if ($barang) {
                                        $set('harga_beli', $barang->harga_beli);
                                        $set('subtotal', floatval($barang->harga_beli) * floatval($get('qty')));
                                        $updateTotal($get, $set);
                                    }
                                }
                            }),
                        TextInput::make('harga_beli')
                            ->label('Harga Beli')
                            ->required()
                            ->numeric()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, Get $get, Set $set) use ($updateTotal) {
                                $set('subtotal', floatval($state) * floatval($get('qty')));
                                $updateTotal($get, $set);
                            }),
                        TextInput::make('qty')
                            ->label('Qty')
                            ->required()
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, Get $get, Set $set) use ($updateTotal) {
                                $set('subtotal', floatval($state) * floatval($get('harga_beli')));
                                $updateTotal($get, $set);
                            }),
                        TextInput::make('subtotal')
                            ->label('Subtotal')
                            ->required()
                            ->numeric()
                            ->readOnly()
                            ->default(0),
                    ])
                    ->live()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $details = $get('details');
                        $total = 0;
                        if (is_array($details)) {
                            foreach ($details as $item) {
                                $qty = floatval($item['qty'] ?? 0);
                                $harga = floatval($item['harga_beli'] ?? 0);
                                $total += ($qty * $harga);
                            }
                        }
                        $set('total_harga', $total);
                    })
                    ->deleteAction(
                        fn ($action) => $action->after(fn(Get $get, Set $set) => (function() use ($get, $set) {
                            $details = $get('details');
                            $total = 0;
                            if (is_array($details)) {
                                foreach ($details as $item) {
                                    $qty = floatval($item['qty'] ?? 0);
                                    $harga = floatval($item['harga_beli'] ?? 0);
                                    $total += ($qty * $harga);
                                }
                            }
                            $set('total_harga', $total);
                        })())
                    )
                    ->columns(4)
                    ->columnSpanFull(),
            ]);
    }
}
