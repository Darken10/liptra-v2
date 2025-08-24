<?php

namespace App\Filament\Resources\Compagnies\Tables;

use Filament\Tables\Table;
use Filament\Actions\Action;
use App\Enums\StatutCompagnie;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Illuminate\Support\Collection;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;

class CompagniesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('sigle')
                    ->searchable(),
                TextColumn::make('slogant')
                    ->searchable(),
                ImageColumn::make('logo_uri')
                    ->label('Logo')
                    ->disk('public')
                    ->square(),
                TextColumn::make('owner.name')
                    ->label('Créé par')
                    ->sortable(),
                TextColumn::make('statut')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        StatutCompagnie::Actif->value => 'success',
                        StatutCompagnie::Inactif->value => 'warning',
                        default => 'gray',
                    })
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
                Action::make('activate')
                    ->label('Activer')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn ($record) => $record->statut !== StatutCompagnie::Actif->value)
                    ->requiresConfirmation()
                    ->modalHeading('Activer la compagnie')
                    ->modalDescription('Confirmez-vous l\'activation de cette compagnie ?')
                    ->action(function ($record) {
                        $record->update(['statut' => StatutCompagnie::Actif->value]);
                        Notification::make()
                            ->title('Compagnie activée')
                            ->success()
                            ->send();
                    }),
                Action::make('deactivate')
                    ->label('Désactiver')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->visible(fn ($record) => $record->statut === StatutCompagnie::Actif->value)
                    ->requiresConfirmation()
                    ->modalHeading('Désactiver la compagnie')
                    ->modalDescription('Confirmez-vous la désactivation de cette compagnie ?')
                    ->action(function ($record) {
                        $record->update(['statut' => StatutCompagnie::Inactif->value]);
                        Notification::make()
                            ->title('Compagnie désactivée')
                            ->success()
                            ->send();
                    }),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('activateSelected')
                        ->label('Activer la sélection')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Activer les compagnies sélectionnées')
                        ->modalDescription('Confirmez-vous l\'activation des compagnies sélectionnées ?')
                        ->action(function (Collection $records) {
                            $records->each->update(['statut' => StatutCompagnie::Actif->value]);
                            Notification::make()
                                ->title('Compagnies activées')
                                ->success()
                                ->send();
                        }),
                    BulkAction::make('deactivateSelected')
                        ->label('Désactiver la sélection')
                        ->icon('heroicon-o-x-mark')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Désactiver les compagnies sélectionnées')
                        ->modalDescription('Confirmez-vous la désactivation des compagnies sélectionnées ?')
                        ->action(function (Collection $records) {
                            $records->each->update(['statut' => StatutCompagnie::Inactif->value]);
                            Notification::make()
                                ->title('Compagnies désactivées')
                                ->success()
                                ->send();
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

