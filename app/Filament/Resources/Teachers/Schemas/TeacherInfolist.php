<?php

namespace App\Filament\Resources\Teachers\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeacherInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Teacher Account')
                    ->schema([
                        ImageEntry::make('avatar')
                            ->label('Photo')
                            ->disk('public')
                            ->circular()
                            ->columnSpanFull(),
                        TextEntry::make('name')
                            ->label('Teacher'),
                        TextEntry::make('email')
                            ->label('Email'),
                        TextEntry::make('role')
                            ->badge(),
                    ])
                    ->columns(2),
                Section::make('Teacher Profile')
                    ->schema([
                        TextEntry::make('teacherProfile.employee_number')
                            ->label('Employee number')
                            ->placeholder('-'),
                        TextEntry::make('teacherProfile.sex')
                            ->badge()
                            ->placeholder('-'),
                        TextEntry::make('teacherProfile.first_name'),
                        TextEntry::make('teacherProfile.middle_name')
                            ->placeholder('-'),
                        TextEntry::make('teacherProfile.last_name'),
                        TextEntry::make('teacherProfile.name_suffix')
                            ->label('Suffix')
                            ->placeholder('-'),
                        TextEntry::make('teacherProfile.birth_date')
                            ->date('F j, Y')
                            ->placeholder('-'),
                        TextEntry::make('teacherProfile.hire_date')
                            ->date('F j, Y')
                            ->placeholder('-'),
                        TextEntry::make('teacherProfile.department')
                            ->placeholder('-'),
                        TextEntry::make('teacherProfile.specialization')
                            ->placeholder('-'),
                        TextEntry::make('teacherProfile.contact_number')
                            ->label('Contact number')
                            ->placeholder('-'),
                        TextEntry::make('teacherProfile.address')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
