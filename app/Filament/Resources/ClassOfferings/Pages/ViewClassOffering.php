<?php

namespace App\Filament\Resources\ClassOfferings\Pages;

use App\Filament\Resources\ClassOfferings\ClassOfferingResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewClassOffering extends ViewRecord
{
    protected static string $resource = ClassOfferingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
