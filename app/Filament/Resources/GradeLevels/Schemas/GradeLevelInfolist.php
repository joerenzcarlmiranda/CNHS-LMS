<?php

namespace App\Filament\Resources\GradeLevels\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GradeLevelInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Grade Level Details')
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('short_name')
                            ->label('Short name')
                            ->placeholder('-'),
                        TextEntry::make('sort_order')
                            ->label('Sort order'),
                        TextEntry::make('academic_stage')
                            ->label('Academic stage')
                            ->badge(),
                        TextEntry::make('is_active')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')
                            ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                        TextEntry::make('sections_count')
                            ->label('Sections'),
                        TextEntry::make('description')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
