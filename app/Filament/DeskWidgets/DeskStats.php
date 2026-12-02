<?php

namespace App\Filament\DeskWidgets;

use App\Models\SurveyQuestion;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Surveys', (string) SurveyQuestion::query()->count())
                ->description('Surveydesk records')
                ->color('primary'),
        ];
    }
}
