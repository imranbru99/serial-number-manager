<?php

namespace App\Filament\DeskWidgets;

use App\Models\SerialNumberManagerRecord;
use App\Models\SerialNumberManagerParty;
use App\Models\SerialNumberManagerCash;
use App\Models\SerialNumberManagerCrew;
use App\Models\SerialNumberManagerSupply;
use App\Models\SerialNumberManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Serial Number Manager', (string) SerialNumberManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Serial Number Manager', (string) SerialNumberManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live party rows')->color('primary'),            Stat::make('Money · Stoneforge', (string) SerialNumberManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Cairo', (string) SerialNumberManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Serial Number Manager', (string) SerialNumberManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Stoneforge', (string) SerialNumberManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live diary rows')->color('primary'),
        ];
    }
}
