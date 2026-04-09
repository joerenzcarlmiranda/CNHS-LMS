<?php

namespace App\Filament\Resources\ClassOfferings\Pages;

use App\Filament\Resources\ClassOfferings\ClassOfferingResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditClassOffering extends EditRecord
{
    protected static string $resource = ClassOfferingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
