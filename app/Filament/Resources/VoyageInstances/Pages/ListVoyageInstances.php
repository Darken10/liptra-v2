<?php

namespace App\Filament\Resources\VoyageInstances\Pages;

use App\Filament\Resources\VoyageInstances\VoyageInstanceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVoyageInstances extends ListRecords
{
    protected static string $resource = VoyageInstanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
