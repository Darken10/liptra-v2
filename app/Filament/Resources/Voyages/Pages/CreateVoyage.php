<?php

namespace App\Filament\Resources\Voyages\Pages;

use App\Filament\Resources\Voyages\VoyageResource;
use App\Models\Gare;
use App\Models\Trajet;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateVoyage extends CreateRecord
{
    protected static string $resource = VoyageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // S'assurer que depart_id et arrive_id sont fournis
        if (! ($data['depart_id'] ?? null) || ! ($data['arrive_id'] ?? null)) {
            return $data; // Laisse la validation de formulaire gérer l'erreur requise
        }

        // Récupérer les villes depuis les gares sélectionnées
        $gareDepart = Gare::query()->select(['id', 'ville_id'])->find($data['depart_id']);
        $gareArrive = Gare::query()->select(['id', 'ville_id'])->find($data['arrive_id']);

        if (! $gareDepart || ! $gareArrive) {
            return $data;
        }

        // Empêcher un trajet où la ville départ == ville arrivée
        if ($gareDepart->ville_id === $gareArrive->ville_id) {
            Notification::make()
                ->title('La ville de départ et d\'arrivée doivent être différentes')
                ->danger()
                ->send();
        }

        // Trouver ou créer le trajet (clé: depart_id ville, arriver_id ville)
        $trajet = Trajet::query()
            ->where('depart_id', $gareDepart->ville_id)
            ->where('arriver_id', $gareArrive->ville_id)
            ->first();

        if (! $trajet) {
            $trajet = Trajet::create([
                'depart_id' => $gareDepart->ville_id,
                'arriver_id' => $gareArrive->ville_id,
                'temps' => $data['temps'] ?? null,
                'user_id' => $data['user_id'] ?? null,
            ]);
        }

        $data['trajet_id'] = $trajet->id;

        return $data;
    }
}
