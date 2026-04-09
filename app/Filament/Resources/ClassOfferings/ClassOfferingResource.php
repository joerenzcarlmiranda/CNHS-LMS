<?php

namespace App\Filament\Resources\ClassOfferings;

use App\Filament\Resources\ClassOfferings\Pages\CreateClassOffering;
use App\Filament\Resources\ClassOfferings\Pages\EditClassOffering;
use App\Filament\Resources\ClassOfferings\Pages\ListClassOfferings;
use App\Filament\Resources\ClassOfferings\Pages\ViewClassOffering;
use App\Filament\Resources\ClassOfferings\Schemas\ClassOfferingForm;
use App\Filament\Resources\ClassOfferings\Schemas\ClassOfferingInfolist;
use App\Filament\Resources\ClassOfferings\Tables\ClassOfferingsTable;
use App\Models\ClassOffering;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ClassOfferingResource extends Resource
{
    protected static ?string $model = ClassOffering::class;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static string | \UnitEnum | null $navigationGroup = 'Academic Delivery';

    protected static ?string $modelLabel = 'class offering';

    protected static ?string $pluralModelLabel = 'class offerings';

    protected static ?string $recordTitleAttribute = 'display_name';

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return ClassOfferingForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ClassOfferingInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClassOfferingsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClassOfferings::route('/'),
            'create' => CreateClassOffering::route('/create'),
            'view' => ViewClassOffering::route('/{record}'),
            'edit' => EditClassOffering::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with([
            'schoolYear',
            'section.gradeLevel',
            'section.enrollments.student',
            'subject',
            'teacher.teacherProfile',
        ]);
    }
}
