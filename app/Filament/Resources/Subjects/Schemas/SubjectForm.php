<?php

namespace App\Filament\Resources\Subjects\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Subject Details')
                    ->description('Create the subjects that will later be attached to class offerings and teacher loads.')
                    ->schema([
                        TextInput::make('code')
                            ->label('Subject code')
                            ->placeholder('ENG-7')
                            ->helperText('Use a concise school code such as ENG-7, MATH-10, or TVL-COOKERY.')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),
                        TextInput::make('name')
                            ->label('Subject name')
                            ->placeholder('English 7')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('short_name')
                            ->label('Short name')
                            ->placeholder('English')
                            ->maxLength(100),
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
