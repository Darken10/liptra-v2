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
    protected $signature = 'voyages:generate-instances {--days=7 : Nombre de jours à planifier à l\'avance}';

    protected $description = 'Génère les instances pour les voyages périodiques (quotidiens ou par jours de semaine)';

    public function handle(): int
    {
        $daysAhead = (int) $this->option('days');
        $start = Carbon::today();
        $end = Carbon::today()->addDays($daysAhead);

        $period = CarbonPeriod::create($start, $end);

        // Récupérer les voyages périodiques
        $voyages = Voyage::query()
            ->where(function ($q) {
                $q->where('is_quotidient', true)
                  ->orWhereNotNull('days');
            })
            ->get();

        $created = 0;

        foreach ($voyages as $voyage) {
            foreach ($period as $date) {
                // Filtrage selon la périodicité
                if ($voyage->is_quotidient) {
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
