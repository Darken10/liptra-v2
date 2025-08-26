<?php

namespace App\Filament\Resources\Voyages\Schemas;

use App\Enums\UserRole;
use App\Models\Pays;
use App\Models\Region;
use App\Models\Ville;
use App\Models\Gare;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class VoyageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Planification
                TextInput::make('heure')
                    ->label('Heure (HH:MM)')
                    ->required(),
                TextInput::make('temps')
                    ->label('Durée (min)')
                    ->numeric()
                    ->required(),
                Toggle::make('is_quotidient')
                    ->label('Périodique quotidien')
                    ->default(true)
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ((bool) $state === true) {
                            // Si on passe en quotidien, on nettoie les jours personnalisés
                            $set('days', []);
                        }
                    }),
                CheckboxList::make('days')
                    ->label('Jours de la semaine')
                    ->options([
                        'monday' => 'Lundi',
                        'tuesday' => 'Mardi',
                        'wednesday' => 'Mercredi',
                        'thursday' => 'Jeudi',
                        'friday' => 'Vendredi',
                        'saturday' => 'Samedi',
                        'sunday' => 'Dimanche',
                    ])
                    ->visible(fn ($get) => ! ((bool) $get('is_quotidient')))
                    ->columns(2),

                // Départ (cascade)
                Select::make('pays_depart_id')
                    ->label('Pays (départ)')
                    ->options(fn () => Pays::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->live()
                    ->afterStateUpdated(fn (callable $set) => [
                        $set('region_depart_id', null),
                        $set('ville_depart_id', null),
                        $set('depart_id', null),
                    ])
                    ->dehydrated(false),
                Select::make('region_depart_id')
                    ->label('Région (départ)')
                    ->options(function (callable $get) {
                        $paysId = $get('pays_depart_id');
                        return $paysId
                            ? Region::query()->where('pays_id', $paysId)->orderBy('name')->pluck('name', 'id')
                            : [];
                    })
                    ->live()
                    ->afterStateUpdated(fn (callable $set) => [
                        $set('ville_depart_id', null),
                        $set('depart_id', null),
                    ])
                    ->dehydrated(false),
                Select::make('ville_depart_id')
                    ->label('Ville (départ)')
                    ->options(function (callable $get) {
                        $regionId = $get('region_depart_id');
                        return $regionId
                            ? Ville::query()->where('region_id', $regionId)->orderBy('name')->pluck('name', 'id')
                            : [];
                    })
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        // Réinitialiser la gare puis sélectionner par défaut la première disponible
                        $set('depart_id', null);
                        $villeId = $get('ville_depart_id');
                        $compagnieId = $get('compagnie_id') ?? Auth::user()?->compagnie_id;
                        if ($villeId) {
                            $id = Gare::query()
                                ->when($villeId, fn ($q) => $q->where('ville_id', $villeId))
                                ->when($compagnieId, fn ($q) => $q->where(function ($q) use ($compagnieId) {
                                    $q->whereNull('compagnie_id')->orWhere('compagnie_id', $compagnieId);
                                }))
                                ->orderBy('name')
                                ->value('id');
                            if ($id) {
                                $set('depart_id', $id);
                            }
                        }
                    })
                    ->dehydrated(false),
                Select::make('depart_id')
                    ->label('Gare de départ')
                    ->options(function (callable $get) {
                        $villeId = $get('ville_depart_id');
                        $compagnieId = $get('compagnie_id') ?? Auth::user()?->compagnie_id;
                        $q = Gare::query();
                        if ($villeId) $q->where('ville_id', $villeId);
                        if ($compagnieId) {
                            $q->where(function ($q) use ($compagnieId) {
                                $q->whereNull('compagnie_id')->orWhere('compagnie_id', $compagnieId);
                            });
                        }
                        return $q->orderBy('name')->pluck('name', 'id');
                    })
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live(),

                // Arrivée (cascade)
                Select::make('pays_arrive_id')
                    ->label('Pays (arrivée)')
                    ->options(fn () => Pays::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->live()
                    ->afterStateUpdated(fn (callable $set) => [
                        $set('region_arrive_id', null),
                        $set('ville_arrive_id', null),
                        $set('arrive_id', null),
                    ])
                    ->dehydrated(false),
                Select::make('region_arrive_id')
                    ->label('Région (arrivée)')
                    ->options(function (callable $get) {
                        $paysId = $get('pays_arrive_id');
                        return $paysId
                            ? Region::query()->where('pays_id', $paysId)->orderBy('name')->pluck('name', 'id')
                            : [];
                    })
                    ->live()
                    ->afterStateUpdated(fn (callable $set) => [
                        $set('ville_arrive_id', null),
                        $set('arrive_id', null),
                    ])
                    ->dehydrated(false),
                Select::make('ville_arrive_id')
                    ->label('Ville (arrivée)')
                    ->options(function (callable $get) {
                        $regionId = $get('region_arrive_id');
                        return $regionId
                            ? Ville::query()->where('region_id', $regionId)->orderBy('name')->pluck('name', 'id')
                            : [];
                    })
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        // Réinitialiser la gare puis sélectionner par défaut la première disponible
                        $set('arrive_id', null);
                        $villeId = $get('ville_arrive_id');
                        $compagnieId = $get('compagnie_id') ?? Auth::user()?->compagnie_id;
                        if ($villeId) {
                            $id = Gare::query()
                                ->when($villeId, fn ($q) => $q->where('ville_id', $villeId))
                                ->when($compagnieId, fn ($q) => $q->where(function ($q) use ($compagnieId) {
                                    $q->whereNull('compagnie_id')->orWhere('compagnie_id', $compagnieId);
                                }))
                                ->orderBy('name')
                                ->value('id');
                            if ($id) {
                                $set('arrive_id', $id);
                            }
                        }
                    })
                    ->dehydrated(false),
                Select::make('arrive_id')
                    ->label('Gare d\'arrivée')
                    ->options(function (callable $get) {
                        $villeId = $get('ville_arrive_id');
                        $compagnieId = $get('compagnie_id') ?? Auth::user()?->compagnie_id;
                        $q = Gare::query();
                        if ($villeId) $q->where('ville_id', $villeId);
                        if ($compagnieId) {
                            $q->where(function ($q) use ($compagnieId) {
                                $q->whereNull('compagnie_id')->orWhere('compagnie_id', $compagnieId);
                            });
                        }
                        return $q->orderBy('name')->pluck('name', 'id');
                    })
                    ->required()
                    ->searchable()
                    ->preload()
                    ->live(),

                // Tarifs & Classe
                TextInput::make('prix')
                    ->numeric()
                    ->required(),
                TextInput::make('prix_aller_retour')
                    ->numeric(),
                TextInput::make('nb_pace')
                    ->label('Nombre de places')
                    ->numeric()
                    ->required(),
                Select::make('classe_id')
                    ->relationship('classe', 'id')
                    ->label('Classe')
                    ->required(),
                Select::make('status')
                    ->label('Statut')
                    ->options([
                        'Actif' => 'Actif',
                        'Inactif' => 'Inactif',
                    ])
                    ->required(),

                // Compagnie & Propriété
                Select::make('compagnie_id')
                    ->relationship('compagnie', 'name')
                    ->label('Compagnie')
                    ->visible(function () {
                        $user = Auth::user();
                        return $user && $user->role === UserRole::SuperAdmin;
                    })
                    ->required(fn () => Auth::user()?->role === UserRole::SuperAdmin)
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        // Si la compagnie change, les gares filtrées changent aussi.
                        // Réinitialiser puis auto-sélectionner la première gare dispo par ville.
                        $set('depart_id', null);
                        $set('arrive_id', null);

                        $villeDepartId = $get('ville_depart_id');
                        if ($villeDepartId) {
                            $id = Gare::query()
                                ->where('ville_id', $villeDepartId)
                                ->when($state, fn ($q) => $q->where(function ($q) use ($state) {
                                    $q->whereNull('compagnie_id')->orWhere('compagnie_id', $state);
                                }))
                                ->orderBy('name')
                                ->value('id');
                            if ($id) {
                                $set('depart_id', $id);
                            }
                        }

                        $villeArriveId = $get('ville_arrive_id');
                        if ($villeArriveId) {
                            $id = Gare::query()
                                ->where('ville_id', $villeArriveId)
                                ->when($state, fn ($q) => $q->where(function ($q) use ($state) {
                                    $q->whereNull('compagnie_id')->orWhere('compagnie_id', $state);
                                }))
                                ->orderBy('name')
                                ->value('id');
                            if ($id) {
                                $set('arrive_id', $id);
                            }
                        }
                    }),
                Hidden::make('compagnie_id')
                    ->default(function () {
                        $user = Auth::user();
                        return ($user && $user->role !== UserRole::SuperAdmin) ? $user->compagnie_id : null;
                    }),
                Hidden::make('user_id')
                    ->default(fn () => Auth::id()),
            ]);
    }
}

