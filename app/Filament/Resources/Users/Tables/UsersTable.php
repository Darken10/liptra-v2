<?php

namespace App\Filament\Resources\Users\Tables;

use App\Enums\StatutUser;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Illuminate\Support\Collection;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('first_name')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('last_name')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('phone')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('email_verified_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('role')
                    ->badge()
                    ->color('primary')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('sexe')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('statut')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        StatutUser::Active->value => 'success',
                        StatutUser::Inactive->value => 'warning',
                        StatutUser::Blocked->value => 'danger',
                        default => 'gray',
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('compagnie.name')
                    ->label('Compagnie')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                    ->visible(fn ($record) => $record->statut !== StatutUser::Active->value)
                    ->requiresConfirmation()
                    ->modalHeading('Activer l\'utilisateur')
                    ->modalDescription('Confirmez-vous l\'activation de cet utilisateur ?')
                    ->action(function ($record) {
                        $record->update(['statut' => StatutUser::Active->value]);
                        Notification::make()
                            ->title('Utilisateur activé')
                            ->success()
                            ->send();
                    }),
                Action::make('deactivate')
                    ->label('Désactiver')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->visible(fn ($record) => $record->statut === StatutUser::Active->value)
                    ->requiresConfirmation()
                    ->modalHeading('Désactiver l\'utilisateur')
                    ->modalDescription('Confirmez-vous la désactivation de cet utilisateur ?')
                    ->action(function ($record) {
                        $record->update(['statut' => StatutUser::Inactive->value]);
                        Notification::make()
                            ->title('Utilisateur désactivé')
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
                        ->modalHeading('Activer les utilisateurs sélectionnés')
                        ->modalDescription('Confirmez-vous l\'activation des utilisateurs sélectionnés ?')
                        ->action(function (Collection $records) {
                            $records->each->update(['statut' => StatutUser::Active->value]);
                            Notification::make()
                                ->title('Utilisateurs activés')
                                ->success()
                                ->send();
                        }),
                    BulkAction::make('deactivateSelected')
                        ->label('Désactiver la sélection')
                        ->icon('heroicon-o-x-mark')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Désactiver les utilisateurs sélectionnés')
                        ->modalDescription('Confirmez-vous la désactivation des utilisateurs sélectionnés ?')
                        ->action(function (Collection $records) {
                            $records->each->update(['statut' => StatutUser::Inactive->value]);
                            Notification::make()
                                ->title('Utilisateurs désactivés')
                                ->success()
                                ->send();
                        }),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

