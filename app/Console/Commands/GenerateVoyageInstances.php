<?php

namespace App\Console\Commands;

use App\Models\Voyage;
use App\Models\VoyageInstance;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateVoyageInstances extends Command
{
    protected $signature = 'voyages:generate-instances 
        {--days=7 : Nombre de jours à planifier à l\'avance}
        {--all : Inclure tous les voyages}
        {--ids=* : Limiter à une liste d\'IDs de voyages}
        {--ignore-periodicity : Ignorer le filtre de périodicité (générer même si non quotidien et sans days)}
    ';

    protected $description = 'Génère les instances pour les voyages périodiques (quotidiens ou par jours de semaine)';

    public function handle(): int
    {
        $daysAhead = (int) $this->option('days');
        $start = Carbon::today();
        $end = Carbon::today()->addDays($daysAhead);

        $period = CarbonPeriod::create($start, $end);

        // Construire la requête de base
        $voyagesQ = Voyage::query();

        $ids = (array) $this->option('ids');
        if (! empty($ids)) {
            $voyagesQ->whereIn('id', $ids);
        }

        $all = (bool) $this->option('all');
        $ignorePeriodicity = (bool) $this->option('ignore-periodicity');

        if (! $all && ! $ignorePeriodicity && empty($ids)) {
            // Filtrer par périodicité seulement si on ne force pas
            $voyagesQ->where(function ($q) {
                $q->where('is_quotidient', true)
                  ->orWhereNotNull('days');
            });
        }

        $voyages = $voyagesQ->get();

        $created = 0;
        $considered = 0;

        foreach ($voyages as $voyage) {
            $considered++;
            foreach ($period as $date) {
                // Filtrage selon la périodicité
                if ($ignorePeriodicity || $all || ! empty($ids)) {
                    // pas de filtre jour
                } elseif ($voyage->is_quotidient) {
                    // tous les jours
                } else {
                    $days = (array) ($voyage->days ?? []);
                    if (! self::dateMatchesDays($date, $days)) {
                        continue;
                    }
                }

                // Éviter doublons
                $exists = VoyageInstance::query()
                    ->where('voyage_id', $voyage->id)
                    ->whereDate('date', $date->toDateString())
                    ->exists();

                if ($exists) {
                    continue;
                }

                DB::transaction(function () use (&$created, $voyage, $date) {
                    $departAt = self::buildDepartAt($date, $voyage->heure);
                    $arriveAt = null;
                    if (! empty($departAt) && ! empty($voyage->temps)) {
                        try {
                            $arriveAt = Carbon::parse($departAt)
                                ->addMinutes((int) $voyage->temps)
                                ->toDateTimeString();
                        } catch (\Throwable $e) {
                            $arriveAt = null;
                        }
                    }

                    $countForDay = VoyageInstance::query()
                        ->where('voyage_id', $voyage->id)
                        ->whereDate('date', $date->toDateString())
                        ->count();

                    $seq = str_pad((string) ($countForDay + 1), 3, '0', STR_PAD_LEFT);
                    $numero = sprintf('VI-%s-%s-%s', $date->format('Ymd'), $voyage->id, $seq);

                    VoyageInstance::create([
                        'date' => $date->toDateString(),
                        'depart_at' => $departAt,
                        'arrive_at' => $arriveAt,
                        'statut' => \App\Enums\StatutVoyageInstance::Disponible->value,
                        'nb_place_total' => (int) ($voyage->nb_pace ?? 0),
                        'nb_place_dispo' => (int) ($voyage->nb_pace ?? 0),
                        'voyage_id' => $voyage->id,
                        'care_id' => null,
                        'created_by' => null,
                        'numero' => $numero,
                    ]);

                    $created++;
                });
            }
        }

        $this->info("Voyages concernés: {$considered}");
        $this->info("Instances créées: {$created}");
        return self::SUCCESS;
    }

    private static function dateMatchesDays(Carbon $date, array $days): bool
    {
        // days stocke des clés en anglais (monday..sunday)
        $map = [
            1 => 'monday',
            2 => 'tuesday',
            3 => 'wednesday',
            4 => 'thursday',
            5 => 'friday',
            6 => 'saturday',
            0 => 'sunday', // Carbon: 0 dimanche
        ];

        $key = $map[$date->dayOfWeek];
        return in_array($key, $days, true);
    }

    private static function buildDepartAt(Carbon $date, ?string $heure): ?string
    {
        if (empty($heure)) {
            return null;
        }
        // heure au format HH:MM
        try {
            [$h, $m] = array_pad(explode(':', $heure), 2, '00');
            return $date->copy()->setTime((int) $h, (int) $m, 0)->toDateTimeString();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
