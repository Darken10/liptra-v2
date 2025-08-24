<?php

namespace App\Filament\Resources\Compagnies\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CompagnieForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('sigle')
                    ->required(),
                TextInput::make('slogant'),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('logo_uri'),
                TextInput::make('user_id')
                    ->numeric(),
                TextInput::make('statut_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
