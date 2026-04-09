<?php

namespace App\Filament\Resources\SchoolYears\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SchoolYearInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('School Year Details')
                    ->schema([
                        TextEntry::make('name')
                            ->label('School year'),
                        TextEntry::make('period')
                            ->label('Period'),
                        TextEntry::make('start_date')
                            ->date('F j, Y'),
                        TextEntry::make('end_date')
                            ->date('F j, Y'),
                        IconEntry::make('is_active')
                            ->label('Active')
                            ->boolean(),
                        TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime('M j, Y g:i A'),
                        TextEntry::make('updated_at')
                            ->label('Last updated')
                            ->since(),
                    ])
                    ->columns(2),
            ]);
    }
}
