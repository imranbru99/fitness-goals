<?php

namespace App\Filament\DeskWidgets;

use App\Models\FitnessAim;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Aims', (string) FitnessAim::query()->count())
                ->description('Trainaim records')
                ->color('primary'),
        ];
    }
}
