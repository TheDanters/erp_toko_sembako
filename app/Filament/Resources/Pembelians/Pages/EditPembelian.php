<?php

namespace App\Filament\Resources\Pembelians\Pages;

use App\Filament\Resources\Pembelians\PembelianResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPembelian extends EditRecord
{
    protected static string $resource = PembelianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak Nota')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->url(fn () => route('cetak.pembelian', $this->record->id))
                ->openUrlInNewTab(),
            DeleteAction::make()->label('Hapus'),
        ];
    }
}
