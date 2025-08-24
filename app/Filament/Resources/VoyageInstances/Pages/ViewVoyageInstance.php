<?php

namespace App\Filament\Resources\VoyageInstances\Pages;

use App\Filament\Resources\VoyageInstances\VoyageInstanceResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVoyageInstance extends ViewRecord
{
    protected static string $resource = VoyageInstanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
