<?php

namespace App\Filament\Resources\VoyageInstances\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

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
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('arrive_at')
                    ->dateTime()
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
                TextColumn::make('care.id')
                    ->searchable(),
                TextColumn::make('created_by')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
