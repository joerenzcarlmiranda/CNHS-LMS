<?php

namespace App\Filament\Resources\Sections\Schemas;

use App\Enums\UserRole;
use App\Models\GradeLevel;
use App\Models\SchoolYear;
use App\Models\Section as SectionRecord;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section as FormSection;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class SectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormSection::make('Section Details')
                    ->description('Create the class sections that students will be enrolled into for a given school year.')
                    ->schema([
                        Select::make('school_year_id')
                            ->label('School year')
                            ->relationship(
                                name: 'schoolYear',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query) => $query->orderByDesc('start_date'),
                            )
                            ->default(fn (): ?int => SchoolYear::query()->active()->value('id'))
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('grade_level_id')
                            ->label('Grade level')
                            ->relationship(
                                name: 'gradeLevel',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query) => $query->orderBy('sort_order'),
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('adviser_id')
                            ->label('Adviser')
                            ->relationship(
                                name: 'adviser',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query) => $query
                                    ->where('role', UserRole::TEACHER->value)
                                    ->orderBy('name'),
                            )
                            ->searchable()
                            ->preload()
                            ->helperText('Optional. Assign a teacher adviser to this section.')
                            ->nullable(),
                        TextInput::make('name')
                            ->label('Section name')
                            ->placeholder('Rizal')
                            ->required()
                            ->maxLength(255)
                            ->scopedUnique(
                                model: SectionRecord::class,
                                column: 'name',
                                ignoreRecord: true,
                                modifyQueryUsing: fn (Builder $query, Get $get) => $query
                                    ->where('school_year_id', $get('school_year_id'))
                                    ->where('grade_level_id', $get('grade_level_id')),
                            ),
                        TextInput::make('room')
                            ->maxLength(255),
                        TextInput::make('capacity')
                            ->integer()
                            ->minValue(1),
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
