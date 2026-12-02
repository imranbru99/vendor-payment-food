<?php

namespace App\Filament\DeskWidgets;

use App\Models\VendorPaymentFoodRecord;
use App\Models\VendorPaymentFoodParty;
use App\Models\VendorPaymentFoodCash;
use App\Models\VendorPaymentFoodCrew;
use App\Models\VendorPaymentFoodSupply;
use App\Models\VendorPaymentFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Vendor Payment Food', (string) VendorPaymentFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Vendor Payment Food', (string) VendorPaymentFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Fielddesk', (string) VendorPaymentFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Paris', (string) VendorPaymentFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Vendor Payment Food', (string) VendorPaymentFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fielddesk', (string) VendorPaymentFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
