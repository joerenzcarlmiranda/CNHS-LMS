<?php

namespace App\Filament\Widgets;

use App\Models\SchoolYear;
use App\Models\Section;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;

class SectionReadinessChart extends ChartWidget
{
    protected ?string $heading = 'Section Adviser Coverage';

    protected string $color = 'info';

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $totalSections = Section::query()->active()->count();
        $sectionsWithAdviser = Section::query()
            ->active()
            ->whereNotNull('adviser_id')
            ->count();
        $sectionsWithoutAdviser = max($totalSections - $sectionsWithAdviser, 0);

        if ($totalSections === 0) {
            return [
                'datasets' => [
                    [
                        'label' => 'Sections',
                        'data' => [1],
                        'backgroundColor' => ['#cbd5e1'],
                        'borderWidth' => 0,
                    ],
                ],
                'labels' => ['No active sections yet'],
            ];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Sections',
                    'data' => [$sectionsWithAdviser, $sectionsWithoutAdviser],
                    'backgroundColor' => ['#0ea5e9', '#cbd5e1'],
                    'borderWidth' => 0,
                ],
            ],
            'labels' => ['With adviser', 'Without adviser'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    public function getDescription(): string | Htmlable | null
    {
        $activeSchoolYear = SchoolYear::query()->active()->latest('start_date')->first();

        return $activeSchoolYear
            ? "For {$activeSchoolYear->name}"
            : 'No active school year selected yet.';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
            'cutout' => '70%',
        ];
    }
}
