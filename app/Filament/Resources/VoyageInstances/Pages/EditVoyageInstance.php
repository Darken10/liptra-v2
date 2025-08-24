<?php

namespace App\Filament\Resources\VoyageInstances\Pages;

use App\Filament\Resources\VoyageInstances\VoyageInstanceResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditVoyageInstance extends EditRecord
{
    protected static string $resource = VoyageInstanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
