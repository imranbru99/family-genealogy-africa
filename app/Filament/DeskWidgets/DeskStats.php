<?php

namespace App\Filament\DeskWidgets;

use App\Models\CultureEntry;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Rite', (string) CultureEntry::query()->count())
                ->description('Family Genealogy Africa records')
                ->color('primary'),
        ];
    }
}
