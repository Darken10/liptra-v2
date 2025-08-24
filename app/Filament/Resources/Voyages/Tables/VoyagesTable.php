<?php

namespace App\Filament\Resources\Voyages\Tables;

use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class VoyagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('trajet.id')->label('Trajet'),
                TextColumn::make('depart.name')->label('Départ'),
                TextColumn::make('arrive.name')->label('Arrivée'),
                TextColumn::make('heure')->label('Heure'),
                TextColumn::make('temps')->label('Durée'),
                TextColumn::make('prix')->money('XOF', true)->sortable(),
                TextColumn::make('nb_pace')->label('Places')->numeric(),
                IconColumn::make('is_quotidient')->boolean()->label('Quotidien'),
                TextColumn::make('compagnie.name')->label('Compagnie')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->dateTime()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_quotidient')->label('Périodique (quotidien)'),
                SelectFilter::make('compagnie_id')
                    ->label('Compagnie')
                    ->relationship('compagnie', 'name'),
                SelectFilter::make('trajet_id')
                    ->label('Trajet')
                    ->relationship('trajet', 'id'),
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'Actif' => 'Actif',
                        'Inactif' => 'Inactif',
                    ]),
            ]);
    }
}

