<?php

namespace App\Filament\Resources\ClassOfferings\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ClassOfferingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([

                // ✅ CLASS DETAILS
                Section::make('Class Offering Details')
                    ->schema([
                        TextEntry::make('subject.code')->label('Subject code'),
                        TextEntry::make('subject.name')->label('Subject'),
                        TextEntry::make('schoolYear.name')->label('School year'),
                        TextEntry::make('section.gradeLevel.name')->label('Grade level'),
                        TextEntry::make('section.name')->label('Section'),
                        TextEntry::make('room')->placeholder('-'),
                        TextEntry::make('schedule_summary')
                            ->label('Schedule')
                            ->placeholder('-'),
                        TextEntry::make('is_active')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')
                            ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                        TextEntry::make('description')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpan(2),

                // ✅ TEACHER CARD
                Section::make('Teacher Information')
                    ->schema([
                        ImageEntry::make('teacher.avatar')
                            ->hiddenLabel()
                            ->disk('public')
                            ->circular()
                            ->size(100)
                            ->defaultImageUrl(asset('images/default_avatar.webp'))
                            ->extraAttributes(['class' => 'mx-auto']),

                        TextEntry::make('teacher.name')
                            ->hiddenLabel()
                            ->weight('bold')
                            ->placeholder('No teacher assigned')
                            ->extraAttributes(['class' => 'text-lg text-center']),

                        TextEntry::make('teacher.email')
                            ->label('Email')
                            ->placeholder('-')
                            ->extraAttributes(['class' => 'text-center']),
                    ])
                    ->columns(1)
                    ->columnSpan(1)
                    ->extraAttributes([
                        'class' => 'text-center'
                    ]),

                // ✅ STUDENTS (FULL WIDTH)
                Section::make('Enrolled Students')
                    ->description('Students enrolled in this section')
                    ->collapsible()
                    ->schema([
                        RepeatableEntry::make('section.enrollments')
                            ->hiddenLabel()
                            ->schema([
                                ImageEntry::make('student.avatar')
                                    ->label('Photo')
                                    ->disk('public')
                                    ->circular()
                                    ->size(40)
                                    ->defaultImageUrl(asset('images/default_avatar.webp')),

                                TextEntry::make('student.name')
                                    ->label('Name')
                                    ->weight('bold'),

                                TextEntry::make('student.studentProfile.lrn')
                                    ->label('LRN')
                                    ->placeholder('-'),

                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge()
                                    ->formatStateUsing(fn ($state) =>
                                        $state instanceof \App\Enums\EnrollmentStatus
                                            ? ucfirst($state->value)
                                            : 'N/A'
                                    ),
                            ])
                            ->columns(4),
                    ])
                    ->columnSpan(3), // ✅ important
            ]);
    }
}