<?php

namespace App\Filament\DeskWidgets;

use App\Models\DailySalesRestaurantRecord;
use App\Models\DailySalesRestaurantParty;
use App\Models\DailySalesRestaurantCash;
use App\Models\DailySalesRestaurantCrew;
use App\Models\DailySalesRestaurantSupply;
use App\Models\DailySalesRestaurantDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Daily Sales Restaurant', (string) DailySalesRestaurantRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Daily Sales Restaurant', (string) DailySalesRestaurantParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live party rows')->color('primary'),            Stat::make('Money · Orchardworks', (string) DailySalesRestaurantCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Sydney', (string) DailySalesRestaurantCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Daily Sales Restaurant', (string) DailySalesRestaurantSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Orchardworks', (string) DailySalesRestaurantDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AUD') . ' · live diary rows')->color('primary'),
        ];
    }
}
