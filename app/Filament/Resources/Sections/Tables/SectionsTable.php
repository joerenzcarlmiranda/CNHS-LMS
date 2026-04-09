<?php

namespace App\Filament\Resources\Sections\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use App\Models\GradeLevel;
use App\Models\SchoolYear;

class SectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                ImageColumn::make('adviser.avatar')
                    ->label('Adviser')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Section')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('gradeLevel.name')
                    ->label('Grade level')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('schoolYear.name')
                    ->label('School year')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('adviser.name')
                    ->label('Adviser')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('capacity')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray')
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
