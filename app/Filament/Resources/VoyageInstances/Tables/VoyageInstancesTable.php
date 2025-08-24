<?php

namespace App\Filament\Resources\VoyageInstances\Tables;

use App\Enums\StatutVoyageInstance;
use App\Enums\UserRole;
use App\Models\Compagnie;
use App\Models\VoyageInstance;
use Illuminate\Support\Facades\Auth;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class VoyageInstancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero')
                    ->label('Numéro')
                    ->searchable(),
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
                SelectFilter::make('voyage_id')
                    ->label('Voyage')
                    ->relationship('voyage', 'id'),
                SelectFilter::make('compagnie_id')
                    ->label('Compagnie')
                    ->options(fn () => Compagnie::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->query(function ($query, $state) {
                        if (empty($state)) return $query;
                        return $query->whereHas('voyage', function ($q) use ($state) {
                            $q->where('compagnie_id', $state);
                        });
                    })
                    ->visible(fn () => Auth::user()?->role === UserRole::SuperAdmin),
                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(StatutVoyageInstance::class),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('reporter')
                    ->label('Reporter')
                    ->icon('heroicon-o-calendar')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('date')
                            ->label('Nouvelle date')
                            ->required(),
                    ])
                    ->action(function (VoyageInstance $record, array $data): void {
                        $record->loadMissing('voyage');
                        $heure = $record->voyage->heure ?? null;
                        $temps = $record->voyage->temps ?? null; // durée en minutes
                        $departAt = null;
                        $arriveAt = null;
                        if (! empty($heure) && ! empty($data['date'])) {
                            try {
                                [$h, $m] = array_pad(explode(':', $heure), 2, '00');
                                $departAt = \Carbon\Carbon::parse($data['date'])
                                    ->setTime((int) $h, (int) $m, 0)
                                    ->toDateTimeString();
                                if (! empty($temps)) {
                                    $arriveAt = \Carbon\Carbon::parse($departAt)
                                        ->addMinutes((int) $temps)
                                        ->toDateTimeString();
                                }
                            } catch (\Throwable $e) {
                                $departAt = null;
                                $arriveAt = null;
                            }
                        }
                        $record->update([
                            'date' => $data['date'],
                            'depart_at' => $departAt,
                            'arrive_at' => $arriveAt,
                        ]);
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

