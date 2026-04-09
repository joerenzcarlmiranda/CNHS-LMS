<?php

namespace App\Filament\Resources\GradeLevels\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GradeLevelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Grade Level Details')
                    ->description('Set up the grade levels that the school will use, such as Grade 7 to Grade 12.')
                    ->schema([
                        TextInput::make('name')
                            ->placeholder('Grade 7')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('short_name')
                            ->label('Short name')
                            ->placeholder('G7')
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),
                        TextInput::make('sort_order')
                            ->label('Sort order')
                            ->helperText('Use 7, 8, 9, 10, 11, or 12 for a Philippine high school setup.')
                            ->integer()
                            ->required()
                            ->minValue(1)
                            ->unique(ignoreRecord: true),
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->inline(false),
                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
