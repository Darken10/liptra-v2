<?php

namespace App\Filament\Resources\VoyageInstances\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class VoyageInstanceInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('date')
                    ->date(),
                TextEntry::make('depart_at')
                    ->dateTime(),
                TextEntry::make('arrive_at')
                    ->dateTime(),
                TextEntry::make('statut'),
                TextEntry::make('nb_place_total')
                    ->numeric(),
                TextEntry::make('nb_place_dispo')
                    ->numeric(),
                TextEntry::make('voyage.id'),
                TextEntry::make('care.id'),
                TextEntry::make('created_by')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
                TextEntry::make('numero'),
            ]);
    }
}
