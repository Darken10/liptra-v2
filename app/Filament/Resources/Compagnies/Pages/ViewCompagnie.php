<?php

namespace App\Filament\Resources\Compagnies\Pages;

use App\Filament\Resources\Compagnies\CompagnieResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCompagnie extends ViewRecord
{
    protected static string $resource = CompagnieResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
