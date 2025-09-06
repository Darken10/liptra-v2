<?php

namespace App\Filament\Resources\VoyageInstances\Schemas;

use Filament\Schemas\Schema;
use App\Enums\StatutVoyageInstance;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;

class VoyageInstanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                    ->required(),
                DateTimePicker::make('depart_at'),
                DateTimePicker::make('arrive_at'),
                Select::make('statut')
                    ->options(StatutVoyageInstance::class)
                    ->required(),
                TextInput::make('nb_place_total')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('nb_place_dispo')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('voyage_id')
                    ->relationship('voyage', 'id')
                    ->required(),
                Select::make('care_id')
                    ->relationship('care', 'id'),
                TextInput::make('created_by')
                    ->numeric(),
                TextInput::make('numero'),
            ]);
    }
}
