<?php

namespace App\Filament\DeskWidgets;

use App\Models\CustomerFeedbackFoodRecord;
use App\Models\CustomerFeedbackFoodParty;
use App\Models\CustomerFeedbackFoodCash;
use App\Models\CustomerFeedbackFoodCrew;
use App\Models\CustomerFeedbackFoodSupply;
use App\Models\CustomerFeedbackFoodDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Customer Feedback Food', (string) CustomerFeedbackFoodRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Customer Feedback Food', (string) CustomerFeedbackFoodParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live party rows')->color('primary'),            Stat::make('Money · Nimbusworks', (string) CustomerFeedbackFoodCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Manila', (string) CustomerFeedbackFoodCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Customer Feedback Food', (string) CustomerFeedbackFoodSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Nimbusworks', (string) CustomerFeedbackFoodDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live diary rows')->color('primary'),
        ];
    }
}
