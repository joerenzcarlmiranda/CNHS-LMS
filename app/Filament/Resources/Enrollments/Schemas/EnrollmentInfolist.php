<?php

namespace App\Filament\Resources\Enrollments\Schemas;

use App\Enums\EnrollmentStatus;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EnrollmentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Enrollment Details')
                    ->schema([
                        ImageEntry::make('student.avatar')
                            ->label('Student photo')
                            ->disk('public')
                            ->circular(),
                        TextEntry::make('student.name')
                            ->label('Student'),
                        TextEntry::make('student.studentProfile.lrn')
                            ->label('LRN')
                            ->placeholder('-'),
                        TextEntry::make('schoolYear.name')
                            ->label('School year'),
                        TextEntry::make('gradeLevel.name')
                            ->label('Grade level'),
                        TextEntry::make('section.name')
                            ->label('Section')
                            ->placeholder('Pending assignment'),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(
                                fn (EnrollmentStatus | string | null $state): string => $state instanceof EnrollmentStatus
                                    ? ($state->getLabel() ?? $state->value)
                                    : ucfirst((string) $state),
                            )
                            ->color(
                                fn (EnrollmentStatus | string | null $state): string | array | null => $state instanceof EnrollmentStatus
                                    ? $state->getColor()
                                    : 'gray',
                            ),
                        TextEntry::make('enrolled_at')
                            ->label('Enrollment date')
                            ->date()
                            ->placeholder('-'),
                        TextEntry::make('remarks')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
