<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientPortalProfessionalRecord;
use App\Models\ClientPortalProfessionalParty;
use App\Models\ClientPortalProfessionalCash;
use App\Models\ClientPortalProfessionalCrew;
use App\Models\ClientPortalProfessionalSupply;
use App\Models\ClientPortalProfessionalDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Client Portal Professional', (string) ClientPortalProfessionalRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Client Portal Professional', (string) ClientPortalProfessionalParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Stonegate', (string) ClientPortalProfessionalCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) ClientPortalProfessionalCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Client Portal Professional', (string) ClientPortalProfessionalSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Stonegate', (string) ClientPortalProfessionalDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
