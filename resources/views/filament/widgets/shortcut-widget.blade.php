<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center gap-4">
            <x-filament::button
                href="{{ \App\Filament\Resources\Penjualans\PenjualanResource::getUrl('create') }}"
                tag="a"
                icon="heroicon-o-shopping-cart"
                size="xl"
            >
                Kasir (Penjualan Baru)
            </x-filament::button>

            <x-filament::button
                href="{{ \App\Filament\Resources\Pembelians\PembelianResource::getUrl('create') }}"
                tag="a"
                icon="heroicon-o-truck"
                size="xl"
                color="success"
            >
                Restock (Pembelian Baru)
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
