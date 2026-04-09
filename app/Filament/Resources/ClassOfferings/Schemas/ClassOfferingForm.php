<?php

namespace App\Filament\Resources\ClassOfferings\Schemas;

use App\Enums\UserRole;
use App\Models\ClassOffering;
use App\Models\SchoolYear;
use App\Models\Section as SectionRecord;
use App\Models\Subject;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section as FormSection;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ClassOfferingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormSection::make('Class Offering Details')
                    ->description('Assign a subject and teacher to a section for the active school year.')
                    ->schema([
                        Select::make('school_year_id')
                            ->label('School year')
                            ->relationship(
                                name: 'schoolYear',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query) => $query->orderByDesc('start_date'),
                            )
                            ->default(fn (): ?int => SchoolYear::query()->active()->value('id'))
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('section_id', null))
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('section_id')
                            ->label('Section')
                            ->relationship(
                                name: 'section',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query, Get $get) => $query
                                    ->with('gradeLevel')
                                    ->where('is_active', true)
                                    ->when(
                                        $get('school_year_id'),
                                        fn (Builder $query, mixed $schoolYearId) => $query->where('school_year_id', $schoolYearId),
                                    )
                                    ->orderBy('name'),
                            )
                            ->getOptionLabelFromRecordUsing(
                                fn (SectionRecord $record): string => $record->gradeLevel
                                    ? "{$record->gradeLevel->name} - {$record->name}"
                                    : $record->name,
                            )
                            ->live()
                            ->afterStateUpdated(function (?int $state, Set $set, Get $get): void {
                                if (blank($state) || filled($get('room'))) {
                                    return;
                                }

                                $set('room', SectionRecord::query()->find($state)?->room);
                            })
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('subject_id')
                            ->label('Subject')
                            ->relationship(
                                name: 'subject',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query) => $query
                                    ->where('is_active', true)
                                    ->orderBy('name'),
                            )
                            ->getOptionLabelFromRecordUsing(
                                fn (Subject $record): string => "{$record->code} - {$record->name}",
                            )
                            ->helperText('The same subject can only be offered once per section.')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->scopedUnique(
                                model: ClassOffering::class,
                                column: 'subject_id',
                                ignoreRecord: true,
                                modifyQueryUsing: fn (Builder $query, Get $get) => $query
                                    ->where('section_id', $get('section_id')),
                            ),
                        Select::make('teacher_id')
                            ->label('Teacher')
                            ->relationship(
                                name: 'teacher',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query) => $query
                                    ->where('role', UserRole::TEACHER->value)
                                    ->orderBy('name'),
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('room')
                            ->label('Room')
                            ->helperText('Optional override if the class uses a different room from the section default.')
                            ->maxLength(255),
                        TextInput::make('schedule_summary')
                            ->label('Schedule')
                            ->placeholder('Mon-Wed-Fri 7:30 AM - 8:30 AM')
                            ->maxLength(255),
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
