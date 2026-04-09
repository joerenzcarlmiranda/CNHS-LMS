<?php

namespace App\Filament\Resources\Enrollments\Schemas;

use App\Enums\EnrollmentStatus;
use App\Enums\UserRole;
use App\Models\Enrollment;
use App\Models\GradeLevel;
use App\Models\SchoolYear;
use App\Models\Section as SectionRecord;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section as FormSection;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormSection::make('Enrollment Details')
                    ->description('Connect a student to the correct school year, grade level, and section.')
                    ->schema([
                        Select::make('student_id')
                            ->label('Student')
                            ->relationship(
                                name: 'student',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query) => $query
                                    ->where('role', UserRole::STUDENT->value)
                                    ->orderBy('name'),
                            )
                            ->helperText('Each student can only have one enrollment record per school year.')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->scopedUnique(
                                model: Enrollment::class,
                                column: 'student_id',
                                ignoreRecord: true,
                                modifyQueryUsing: fn (Builder $query, Get $get) => $query
                                    ->where('school_year_id', $get('school_year_id')),
                            ),
                        Select::make('school_year_id')
                            ->label('School year')
                            ->relationship(
                                name: 'schoolYear',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query) => $query->orderByDesc('start_date'),
                            )
                            ->default(fn (): ?int => SchoolYear::query()->active()->value('id'))
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('section_id', null))
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('grade_level_id')
                            ->label('Grade level')
                            ->relationship(
                                name: 'gradeLevel',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query) => $query->orderBy('sort_order'),
                            )
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('section_id', null))
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('section_id')
                            ->label('Section')
                            ->relationship(
                                name: 'section',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query, Get $get) => $query
                                    ->with('gradeLevel')
                                    ->where('is_active', true)
                                    ->when(
                                        $get('school_year_id'),
                                        fn (Builder $query, mixed $schoolYearId) => $query->where('school_year_id', $schoolYearId),
                                    )
                                    ->when(
                                        $get('grade_level_id'),
                                        fn (Builder $query, mixed $gradeLevelId) => $query->where('grade_level_id', $gradeLevelId),
                                    )
                                    ->orderBy('name'),
                            )
                            ->getOptionLabelFromRecordUsing(
                                fn (SectionRecord $record): string => $record->gradeLevel
                                    ? "{$record->gradeLevel->name} - {$record->name}"
                                    : $record->name,
                            )
                            ->helperText('Optional while section assignment is still pending.')
                            ->disabled(fn (Get $get): bool => blank($get('school_year_id')) || blank($get('grade_level_id')))
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Select::make('status')
                            ->label('Enrollment status')
                            ->options(EnrollmentStatus::options())
                            ->default(EnrollmentStatus::ENROLLED->value)
                            ->native(false)
                            ->required(),
                        DatePicker::make('enrolled_at')
                            ->label('Enrollment date')
                            ->default(today())
                            ->native(false)
                            ->required(),
                        Textarea::make('remarks')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
