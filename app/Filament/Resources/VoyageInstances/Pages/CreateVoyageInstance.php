<?php

namespace App\Filament\Resources\VoyageInstances\Pages;

use App\Filament\Resources\VoyageInstances\VoyageInstanceResource;
use App\Models\VoyageInstance;
use App\Models\Voyage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Filament\Resources\Pages\CreateRecord;

class CreateVoyageInstance extends CreateRecord
{
    protected static string $resource = VoyageInstanceResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = $data['created_by'] ?? Auth::id();

        // Initialiser nb_place_dispo si vide
        if (empty($data['nb_place_dispo']) && ! empty($data['nb_place_total'])) {
            $data['nb_place_dispo'] = (int) $data['nb_place_total'];
        }

        // Si pas d'heure de départ renseignée mais qu'on a la date + voyage, utiliser l'heure du voyage
        if (empty($data['depart_at']) && ! empty($data['date']) && ! empty($data['voyage_id'])) {
            $voyage = Voyage::find($data['voyage_id']);
            if ($voyage && ! empty($voyage->heure)) {
                try {
                    [$h, $m] = array_pad(explode(':', $voyage->heure), 2, '00');
                    $data['depart_at'] = Carbon::parse($data['date'])
                        ->setTime((int) $h, (int) $m, 0)
                        ->toDateTimeString();
                } catch (\Throwable $e) {
                    // ignore
                }
            }
        }

        // Calculer l'heure d'arrivée si possible (depart_at + temps minutes)
        if (! empty($data['depart_at']) && ! empty($data['voyage_id'])) {
            $voyage = $voyage ?? Voyage::find($data['voyage_id']);
            if ($voyage && ! empty($voyage->temps)) {
                try {
                    $data['arrive_at'] = Carbon::parse($data['depart_at'])
                        ->addMinutes((int) $voyage->temps)
                        ->toDateTimeString();
                } catch (\Throwable $e) {
                    // ignore
                }
            }
        }

        // Générer un numéro unique s'il est manquant
        if (empty($data['numero'])) {
            $datePart = isset($data['date']) ? date('Ymd', strtotime($data['date'])) : now()->format('Ymd');
            $voyageId = $data['voyage_id'] ?? 'X';

            $countForDay = VoyageInstance::query()
                ->when(isset($data['date']), fn ($q) => $q->whereDate('date', $data['date']))
                ->when(isset($data['voyage_id']), fn ($q) => $q->where('voyage_id', $data['voyage_id']))
                ->count();

            $seq = str_pad((string) ($countForDay + 1), 3, '0', STR_PAD_LEFT);
            $data['numero'] = sprintf('VI-%s-%s-%s', $datePart, $voyageId, $seq);
        }

        return $data;
    }
}

