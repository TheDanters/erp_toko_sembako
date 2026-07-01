<?php

namespace App\Filament\Resources\Penjualans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use App\Models\Barang;
use Filament\Schemas\Schema;

class PenjualanForm
{
    public static function configure(Schema $schema): Schema
    {
        $updateTotal = function (Get $get, Set $set) {
            $details = $get('../../details');
            $total = 0;
            if (is_array($details)) {
                foreach ($details as $item) {
                    $qty = floatval($item['qty'] ?? 0);
                    $harga = floatval($item['harga_jual'] ?? 0);
                    $total += ($qty * $harga);
                }
            }
            $set('../../total_harga', $total);
            
            $uangBayar = floatval($get('../../uang_bayar') ?? 0);
            $set('../../uang_kembali', max(0, $uangBayar - $total));
        };

        return $schema
            ->components([
                TextInput::make('no_transaksi')
                    ->label('No. Transaksi / Invoice')
                    ->default(fn () => 'INV-' . time())
                    ->readOnly()
                    ->required(),
                DatePicker::make('tanggal')
                    ->label('Tanggal Penjualan')
                    ->default(now())
                    ->required(),
                TextInput::make('total_harga')
                    ->label('Total Belanja')
                    ->prefix('Rp')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->readOnly(),
                TextInput::make('uang_bayar')
                    ->label('Uang Bayar')
                    ->prefix('Rp')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, Get $get, Set $set) {
                        $totalHarga = floatval($get('total_harga') ?? 0);
                        $uangBayar = floatval($state ?? 0);
                        $set('uang_kembali', max(0, $uangBayar - $totalHarga));
                    })
                    ->rules([
                        fn (Get $get) => function (string $attribute, $value, \Closure $fail) use ($get) {
                            $total = floatval($get('total_harga') ?? 0);
                            if (floatval($value) < $total) {
                                $fail("Uang bayar tidak boleh kurang dari total harga (Rp " . number_format($total, 0, ',', '.') . ").");
                            }
                        },
                    ]),
                TextInput::make('uang_kembali')
                    ->label('Uang Kembali')
                    ->prefix('Rp')
                    ->required()
                    ->numeric()
                    ->default(0.0)
                    ->readOnly(),
                Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->columnSpanFull(),

                Repeater::make('details')
                    ->label('Item Belanja / Detail Penjualan')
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
                                        $set('harga_jual', $barang->harga_jual);
                                        $set('stok_tersedia', $barang->stok);
                                        $set('subtotal', floatval($barang->harga_jual) * floatval($get('qty')));
                                        $updateTotal($get, $set);
                                    }
                                }
                            }),
                        TextInput::make('harga_jual')
                            ->label('Harga Jual')
                            ->required()
                            ->numeric()
                            ->readOnly(),
                        TextInput::make('stok_tersedia')
                            ->label('Stok Tersedia')
                            ->numeric()
                            ->readOnly()
                            ->dehydrated(false),
                        TextInput::make('qty')
                            ->label('Qty')
                            ->required()
                            ->numeric()
                            ->default(1)
                            ->minValue(1)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, Get $get, Set $set) use ($updateTotal) {
                                $set('subtotal', floatval($state) * floatval($get('harga_jual')));
                                $updateTotal($get, $set);
                            })
                            ->rules([
                                fn (Get $get) => function (string $attribute, $value, \Closure $fail) use ($get) {
                                    $stok = $get('stok_tersedia');
                                    if ($stok !== null && intval($value) > intval($stok)) {
                                        $fail("Qty melebihi stok yang tersedia ({$stok}).");
                                    }
                                },
                            ]),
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
                                $harga = floatval($item['harga_jual'] ?? 0);
                                $total += ($qty * $harga);
                            }
                        }
                        $set('total_harga', $total);
                        $uangBayar = floatval($get('uang_bayar') ?? 0);
                        $set('uang_kembali', max(0, $uangBayar - $total));
                    })
                    ->deleteAction(
                        fn ($action) => $action->after(fn(Get $get, Set $set) => (function() use ($get, $set) {
                            $details = $get('details');
                            $total = 0;
                            if (is_array($details)) {
                                foreach ($details as $item) {
                                    $qty = floatval($item['qty'] ?? 0);
                                    $harga = floatval($item['harga_jual'] ?? 0);
                                    $total += ($qty * $harga);
                                }
                            }
                            $set('total_harga', $total);
                            $uangBayar = floatval($get('uang_bayar') ?? 0);
                            $set('uang_kembali', max(0, $uangBayar - $total));
                        })())
                    )
                    ->columns(5)
                    ->columnSpanFull(),
            ]);
    }
}
