<?php

namespace App\Filament\Resources\Compagnies\Pages;

use App\Filament\Resources\Compagnies\CompagnieResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateCompagnie extends CreateRecord
{
    protected static string $resource = CompagnieResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();
        return $data;
    }
}
