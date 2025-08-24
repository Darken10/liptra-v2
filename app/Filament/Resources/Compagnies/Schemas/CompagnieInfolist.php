<?php

namespace App\Filament\Resources\Compagnies\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CompagnieInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('sigle'),
                TextEntry::make('slogant'),
                TextEntry::make('logo_uri'),
                TextEntry::make('user_id')
                    ->numeric(),
                TextEntry::make('statut_id')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
