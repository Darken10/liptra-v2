<?php

namespace App\Filament\Resources\VoyageInstances\Schemas;

use App\Enums\StatutVoyageInstance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Unique;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VoyageInstanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('numero')
                    ->label('Numéro')
                    ->readOnly()
                    ->dehydrated(),
                DatePicker::make('date')
                    ->required()
                    ->unique(
                        table: 'voyage_instances',
                        column: 'date',
                        ignoreRecord: true,
                        modifyRuleUsing: function (Unique $rule, callable $get) {
                            $voyageId = $get('voyage_id');
                            return $voyageId ? $rule->where('voyage_id', $voyageId) : $rule;
                        }
                    )
                    ->helperText('Une seule instance par voyage et par date.'),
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
                Hidden::make('created_by')
                    ->default(fn () => Auth::id()),
            ]);
    }
}

