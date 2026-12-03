<?php

namespace App\Filament\DeskWidgets;

use App\Models\MultiGarageManagerRecord;
use App\Models\MultiGarageManagerParty;
use App\Models\MultiGarageManagerCash;
use App\Models\MultiGarageManagerCrew;
use App\Models\MultiGarageManagerSupply;
use App\Models\MultiGarageManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Multi Garage Manager', (string) MultiGarageManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Multi Garage Manager', (string) MultiGarageManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Quarryloft', (string) MultiGarageManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Toronto', (string) MultiGarageManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Multi Garage Manager', (string) MultiGarageManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quarryloft', (string) MultiGarageManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
