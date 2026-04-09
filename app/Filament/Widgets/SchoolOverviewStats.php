<?php

namespace App\Filament\Widgets;

use App\Enums\UserRole;
use App\Filament\Resources\GradeLevels\GradeLevelResource;
use App\Filament\Resources\SchoolYears\SchoolYearResource;
use App\Filament\Resources\Sections\SectionResource;
use App\Filament\Resources\StudentResource;
use App\Filament\Resources\Teachers\TeacherResource;
use App\Models\GradeLevel;
use App\Models\SchoolYear;
use App\Models\Section;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SchoolOverviewStats extends StatsOverviewWidget
{
    protected ?string $heading = 'School Overview';

    protected ?string $description = 'Quick counts for people records and academic structure.';

    protected int | array | null $columns = [
        'md' => 2,
        'xl' => 5,
    ];

    protected function getStats(): array
    {
        $studentCount = User::query()->where('role', UserRole::STUDENT->value)->count();
        $teacherCount = User::query()->where('role', UserRole::TEACHER->value)->count();
        $gradeLevelCount = GradeLevel::query()->active()->count();
        $sectionCount = Section::query()->active()->count();
        $sectionsWithAdviserCount = Section::query()->whereNotNull('adviser_id')->count();
        $activeSchoolYear = SchoolYear::query()->active()->latest('start_date')->first();

        return [
            Stat::make('Students', number_format($studentCount))
                ->description('Registered learner accounts')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('success')
                ->url(StudentResource::getUrl()),
            Stat::make('Teachers', number_format($teacherCount))
                ->description('Faculty accounts with platform access')
                ->descriptionIcon('heroicon-o-academic-cap')
                ->color('info')
                ->url(TeacherResource::getUrl()),
            Stat::make('Grade Levels', number_format($gradeLevelCount))
                ->description('Configured active levels for the school')
                ->descriptionIcon('heroicon-o-bars-3-bottom-left')
                ->color('warning')
                ->url(GradeLevelResource::getUrl()),
            Stat::make('Sections', number_format($sectionCount))
                ->description(
                    $sectionCount > 0
                        ? number_format($sectionsWithAdviserCount) . ' section advisers assigned'
                        : 'Create sections and assign advisers'
                )
                ->descriptionIcon('heroicon-o-building-office-2')
                ->color('primary')
                ->url(SectionResource::getUrl()),
            Stat::make('Active School Year', $activeSchoolYear?->name ?? 'Not set')
                ->description('Current academic cycle')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color($activeSchoolYear ? 'success' : 'gray')
                ->url(SchoolYearResource::getUrl()),
        ];
    }
}
