<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\SchoolOverviewStats;
use App\Filament\Widgets\SchoolSetupChart;
use App\Filament\Widgets\SectionReadinessChart;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected Width | string | null $maxContentWidth = Width::Full;

    public function getSubheading(): string | Htmlable | null
    {
        return 'Overview of your people management and academic setup.';
    }

    public function getWidgets(): array
    {
        return [
            SchoolOverviewStats::class,
            SchoolSetupChart::class,
            SectionReadinessChart::class,
        ];
    }

    public function getColumns(): int | array
    {
        return [
            'md' => 2,
            'xl' => 2,
        ];
    }
}
