<?php

namespace App\Filament\Resources\VoyageInstances\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;

class VoyageInstancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                    ->date()
                    ->sortable(),
                TextColumn::make('depart_at')
                    ->time()
                    ->sortable(),
                TextColumn::make('arrive_at')
                    ->time()
                    ->sortable(),
                TextColumn::make('statut')
                    ->searchable(),
                TextColumn::make('nb_place_total')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('nb_place_dispo')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('voyage.id')
                    ->searchable(),
                TextColumn::make('care.numero')
                    ->searchable(),
                TextColumn::make('created_by')
                    ->numeric()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('numero')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
