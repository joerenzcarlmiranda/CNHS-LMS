<?php

namespace App\Filament\Resources\StudentResource\Tables;

use App\Models\User;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                ImageColumn::make('avatar')
                    ->label('Photo')
                    ->disk('public')
                    ->circular()
                    ->defaultImageUrl(asset('images/default_avatar.webp')),
                TextColumn::make('studentProfile.lrn')
                    ->label('LRN')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Student')
                    ->description(fn (User $record): ?string => $record->email)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('studentProfile.sex')
                    ->badge()
                    ->sortable(),
                TextColumn::make('studentProfile.contact_number')
                    ->label('Contact')
                    ->searchable(),
                TextColumn::make('studentProfile.guardian_name')
                    ->label('Guardian')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M j, Y g:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('sex')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;

                        if (blank($value)) {
                            return $query;
                        }

                        return $query->whereHas('studentProfile', fn (Builder $studentProfileQuery): Builder => $studentProfileQuery->where('sex', $value));
                    }),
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
