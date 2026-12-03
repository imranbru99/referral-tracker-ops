<?php

namespace App\Filament\DeskWidgets;

use App\Models\ReferralTrackerOpsRecord;
use App\Models\ReferralTrackerOpsParty;
use App\Models\ReferralTrackerOpsCash;
use App\Models\ReferralTrackerOpsCrew;
use App\Models\ReferralTrackerOpsSupply;
use App\Models\ReferralTrackerOpsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Referral Tracker', (string) ReferralTrackerOpsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Referral Tracker', (string) ReferralTrackerOpsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live party rows')->color('primary'),            Stat::make('Money · Driftandco', (string) ReferralTrackerOpsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mexico City', (string) ReferralTrackerOpsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Referral Tracker', (string) ReferralTrackerOpsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Driftandco', (string) ReferralTrackerOpsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live diary rows')->color('primary'),
        ];
    }
}
