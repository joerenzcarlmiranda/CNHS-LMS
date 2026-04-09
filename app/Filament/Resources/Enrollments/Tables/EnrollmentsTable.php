<?php

namespace App\Filament\Resources\Enrollments\Tables;

use App\Enums\EnrollmentStatus;
use App\Models\GradeLevel;
use App\Models\SchoolYear;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EnrollmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('enrolled_at', 'desc')
            ->columns([
                ImageColumn::make('student.avatar')
                    ->label('Student')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(asset('images/default_avatar.webp')),
                TextColumn::make('student.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('student.studentProfile.lrn')
                    ->label('LRN')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('schoolYear.name')
                    ->label('School year')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('gradeLevel.name')
                    ->label('Grade level')
                    ->sortable(),
                TextColumn::make('section.name')
                    ->label('Section')
                    ->placeholder('Pending assignment')
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn (EnrollmentStatus | string | null $state): string => $state instanceof EnrollmentStatus
                            ? ($state->getLabel() ?? $state->value)
                            : ucfirst((string) $state),
                    )
                    ->color(
                        fn (EnrollmentStatus | string | null $state): string | array | null => $state instanceof EnrollmentStatus
                            ? $state->getColor()
                            : 'gray',
                    )
                    ->sortable(),
                TextColumn::make('enrolled_at')
                    ->label('Enrollment date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('school_year_id')
                    ->label('School year')
                    ->options(fn (): array => SchoolYear::query()
                        ->orderByDesc('start_date')
                        ->pluck('name', 'id')
                        ->all()),
                SelectFilter::make('grade_level_id')
                    ->label('Grade level')
                    ->options(fn (): array => GradeLevel::query()
                        ->orderBy('sort_order')
                        ->pluck('name', 'id')
                        ->all()),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(EnrollmentStatus::options()),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
