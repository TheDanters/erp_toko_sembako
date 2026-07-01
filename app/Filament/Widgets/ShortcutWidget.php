<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class ShortcutWidget extends Widget
{
    protected int | string | array $columnSpan = 'full';

    protected string $view = 'filament.widgets.shortcut-widget';

    public static function canView(): bool
    {
        return auth()->user()->hasRole(['super_admin', 'pemilik', 'kasir', 'admin_gudang']);
    }
}
