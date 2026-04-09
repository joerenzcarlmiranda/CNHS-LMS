<?php

namespace App\Filament\Resources\SchoolYears\Schemas;

use App\Models\SchoolYear;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SchoolYearForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('School Year Details')
                    ->description('Create the academic year that the school will use for enrollment and class scheduling.')
                    ->schema([
                        TextInput::make('name')
                            ->label('School year name')
                            ->placeholder('SY 2026-2027')
                            ->helperText('Example: SY 2026-2027')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->columnSpanFull(),
                        DatePicker::make('start_date')
                            ->label('Start date')
                            ->required()
                            ->native(false),
                        DatePicker::make('end_date')
                            ->label('End date')
                            ->required()
                            ->native(false)
                            ->afterOrEqual('start_date'),
                        Toggle::make('is_active')
                            ->label('Set as active school year')
                            ->helperText('Only one school year can be active at a time. Activating this one will automatically deactivate the others.')
                            ->default(fn (): bool => SchoolYear::query()->doesntExist())
                            ->inline(false)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
