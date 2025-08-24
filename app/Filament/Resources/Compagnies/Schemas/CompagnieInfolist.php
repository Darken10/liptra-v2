<?php

namespace App\Filament\Resources\Compagnies\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class CompagnieInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('sigle'),
                TextEntry::make('slogant'),
                ImageEntry::make('logo_uri')
                    ->label('Logo')
                    ->getStateUsing(fn ($record) => $record->logo_uri ? Storage::disk('public')->url($record->logo_uri) : null)
                    ->square(),
                TextEntry::make('owner.name')
                    ->label('Créé par'),
                TextEntry::make('statut')
                    ->label('Statut'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
