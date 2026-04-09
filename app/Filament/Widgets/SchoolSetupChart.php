<?php

namespace App\Filament\Widgets;

use App\Models\GradeLevel;
use Filament\Widgets\ChartWidget;

class SchoolSetupChart extends ChartWidget
{
    protected ?string $heading = 'Sections by Grade Level';

    protected ?string $description = 'Active sections grouped by grade level.';

    protected string $color = 'warning';

    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $gradeLevels = GradeLevel::query()
            ->withCount([
                'sections as active_sections_count' => fn ($query) => $query->where('is_active', true),
            ])
            ->orderBy('sort_order')
            ->get();

        if ($gradeLevels->isEmpty()) {
            return [
                'datasets' => [
                    [
                        'label' => 'Sections',
                        'data' => [0],
                        'backgroundColor' => ['#f59e0b'],
                        'borderRadius' => 10,
                    ],
                ],
                'labels' => ['No grade levels yet'],
            ];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Active sections',
                    'data' => $gradeLevels->pluck('active_sections_count')->all(),
                    'backgroundColor' => ['#f59e0b', '#fbbf24', '#fb7185', '#38bdf8', '#34d399', '#a78bfa'],
                    'borderRadius' => 10,
                ],
            ],
            'labels' => $gradeLevels->pluck('name')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
        ];
    }
}
