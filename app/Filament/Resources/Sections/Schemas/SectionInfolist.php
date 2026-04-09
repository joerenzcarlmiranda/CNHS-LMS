<?php

namespace App\Filament\Resources\Sections\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SectionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Section Details')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Section'),
                        TextEntry::make('gradeLevel.name')
                            ->label('Grade level'),
                        TextEntry::make('schoolYear.name')
                            ->label('School year'),
                        TextEntry::make('room')
                            ->placeholder('-'),
                        TextEntry::make('capacity')
                            ->placeholder('-'),
                        TextEntry::make('is_active')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')
                            ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                        ImageEntry::make('adviser.avatar')
                            ->label('Adviser photo')
                            ->disk('public')
                            ->circular(),
                        TextEntry::make('adviser.name')
                            ->label('Adviser')
                            ->placeholder('-'),
                        TextEntry::make('description')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
