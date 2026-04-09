<?php

namespace App\Filament\Resources\ClassOfferings\Pages;

use App\Filament\Resources\ClassOfferings\ClassOfferingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClassOfferings extends ListRecords
{
    protected static string $resource = ClassOfferingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
