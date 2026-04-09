<?php

namespace App\Filament\Resources\StudentResource\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Student Account')
                    ->schema([
                        ImageEntry::make('avatar')
                            ->label('Photo')
                            ->disk('public')
                            ->circular()
                            ->columnSpanFull(),
                        TextEntry::make('name')
                            ->label('Student'),
                        TextEntry::make('email')
                            ->label('Email'),
                        TextEntry::make('role')
                            ->badge(),
                    ])
                    ->columns(2),
                Section::make('Student Profile')
                    ->schema([
                        TextEntry::make('studentProfile.lrn')
                            ->label('LRN'),
                        TextEntry::make('studentProfile.sex')
                            ->badge(),
                        TextEntry::make('studentProfile.first_name'),
                        TextEntry::make('studentProfile.middle_name')
                            ->placeholder('-'),
                        TextEntry::make('studentProfile.last_name'),
                        TextEntry::make('studentProfile.name_suffix')
                            ->label('Suffix')
                            ->placeholder('-'),
                        TextEntry::make('studentProfile.birth_date')
                            ->date('F j, Y')
                            ->placeholder('-'),
                        TextEntry::make('studentProfile.contact_number')
                            ->label('Contact number')
                            ->placeholder('-'),
                        TextEntry::make('studentProfile.guardian_name')
                            ->label('Guardian')
                            ->placeholder('-'),
                        TextEntry::make('studentProfile.guardian_contact')
                            ->label('Guardian contact')
                            ->placeholder('-'),
                        TextEntry::make('studentProfile.address')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
