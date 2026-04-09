<?php

namespace App\Filament\Resources\Teachers\Tables;

use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TeachersTable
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
                TextColumn::make('teacherProfile.employee_number')
                    ->label('Employee No.')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Teacher')
                    ->description(fn (User $record): ?string => $record->email)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('teacherProfile.department')
                    ->label('Department')
                    ->badge()
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('teacherProfile.specialization')
                    ->label('Specialization')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('teacherProfile.sex')
                    ->label('Gender')
                    ->badge()
                    ->sortable(),
                TextColumn::make('teacherProfile.contact_number')
                    ->label('Contact')
                    ->searchable(),
                TextColumn::make('teacherProfile.hire_date')
                    ->label('Hired')
                    ->date('M j, Y')
                    ->sortable()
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

                        return $query->whereHas('teacherProfile', fn (Builder $teacherProfileQuery): Builder => $teacherProfileQuery->where('sex', $value));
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
