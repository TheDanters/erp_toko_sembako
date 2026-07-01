<?php

namespace App\Filament\Resources\Suppliers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SupplierForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->label('Nama Supplier')
                    ->required(),
                Textarea::make('alamat')
                    ->label('Alamat Lengkap')
                    ->columnSpanFull(),
                TextInput::make('no_telp')
                    ->label('No. Telepon / HP')
                    ->tel(),
                TextInput::make('email')
                    ->label('Email')
                    ->email(),
            ]);
    }
}
