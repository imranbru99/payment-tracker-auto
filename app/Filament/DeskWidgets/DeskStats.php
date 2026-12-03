<?php

namespace App\Filament\DeskWidgets;

use App\Models\PaymentTrackerAutoRecord;
use App\Models\PaymentTrackerAutoParty;
use App\Models\PaymentTrackerAutoCash;
use App\Models\PaymentTrackerAutoCrew;
use App\Models\PaymentTrackerAutoSupply;
use App\Models\PaymentTrackerAutoDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Payment Tracker Auto', (string) PaymentTrackerAutoRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Payment Tracker Auto', (string) PaymentTrackerAutoParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbusloft', (string) PaymentTrackerAutoCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Kathmandu', (string) PaymentTrackerAutoCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Payment Tracker Auto', (string) PaymentTrackerAutoSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbusloft', (string) PaymentTrackerAutoDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NPR') . ' · live diary rows')->color('primary'),
        ];
    }
}
