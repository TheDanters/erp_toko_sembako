<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Actions\Action;

class Laporan extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';

    protected string $view = 'filament.pages.laporan';

    protected static ?string $navigationLabel = 'Laporan Keuangan';

    protected static ?string $title = 'Laporan Keuangan';

    protected static \UnitEnum|string|null $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 3;

    public ?array $data = [];

    public static function canView(): bool
    {
        return auth()->user()->hasRole(['super_admin', 'pemilik']);
    }

    public function mount(): void
    {
        $this->form->fill([
            'periode' => 'bulan_ini',
            'tanggal_mulai' => now()->startOfMonth()->format('Y-m-d'),
            'tanggal_selesai' => now()->format('Y-m-d'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Select::make('periode')
                    ->label('Periode Laporan')
                    ->options([
                        'hari_ini' => 'Hari Ini',
                        'kemarin' => 'Kemarin',
                        '7_hari' => '7 Hari Terakhir',
                        '30_hari' => '30 Hari Terakhir',
                        'bulan_ini' => 'Bulan Ini',
                        'bulan_lalu' => 'Bulan Lalu',
                        'kustom' => 'Kustom / Pilih Tanggal',
                    ])
                    ->default('bulan_ini')
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set) {
                        $today = now();
                        switch ($state) {
                            case 'hari_ini':
                                $set('tanggal_mulai', $today->format('Y-m-d'));
                                $set('tanggal_selesai', $today->format('Y-m-d'));
                                break;
                            case 'kemarin':
                                $yesterday = now()->subDay();
                                $set('tanggal_mulai', $yesterday->format('Y-m-d'));
                                $set('tanggal_selesai', $yesterday->format('Y-m-d'));
                                break;
                            case '7_hari':
                                $set('tanggal_mulai', now()->subDays(6)->format('Y-m-d'));
                                $set('tanggal_selesai', $today->format('Y-m-d'));
                                break;
                            case '30_hari':
                                $set('tanggal_mulai', now()->subDays(29)->format('Y-m-d'));
                                $set('tanggal_selesai', $today->format('Y-m-d'));
                                break;
                            case 'bulan_ini':
                                $set('tanggal_mulai', now()->startOfMonth()->format('Y-m-d'));
                                $set('tanggal_selesai', $today->format('Y-m-d'));
                                break;
                            case 'bulan_lalu':
                                $set('tanggal_mulai', now()->subMonth()->startOfMonth()->format('Y-m-d'));
                                $set('tanggal_selesai', now()->subMonth()->endOfMonth()->format('Y-m-d'));
                                break;
                        }
                    }),
                DatePicker::make('tanggal_mulai')
                    ->label('Tanggal Mulai')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('periode', 'kustom');
                    }),
                DatePicker::make('tanggal_selesai')
                    ->label('Tanggal Selesai')
                    ->required()
                    ->live()
                    ->afterStateUpdated(function (Set $set) {
                        $set('periode', 'kustom');
                    }),
            ])
            ->columns(3)
            ->statePath('data');
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetak')
                ->label('Cetak Laporan')
                ->icon('heroicon-o-printer')
                ->color('success')
                ->url(fn () => route('cetak.laporan', [
                    'mulai' => $this->data['tanggal_mulai'] ?? now()->startOfMonth()->format('Y-m-d'),
                    'selesai' => $this->data['tanggal_selesai'] ?? now()->format('Y-m-d'),
                ]))
                ->openUrlInNewTab(),
        ];
    }

    public function getViewData(): array
    {
        $startDate = $this->data['tanggal_mulai'] ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $this->data['tanggal_selesai'] ?? now()->format('Y-m-d');

        $penjualans = \App\Models\Penjualan::whereBetween('tanggal', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->latest('tanggal')
            ->get();

        $pembelians = \App\Models\Pembelian::with('supplier')->whereBetween('tanggal', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->latest('tanggal')
            ->get();

        $totalPenjualan = $penjualans->sum('total_harga');
        $totalPembelian = $pembelians->sum('total_harga');
        $labaKotor = $totalPenjualan - $totalPembelian;

        return compact('penjualans', 'pembelians', 'totalPenjualan', 'totalPembelian', 'labaKotor');
    }
}
