<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Classe;
use App\Models\Confort;
use App\Models\User;

class ClassesSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::orderBy('id')->first();

        // Définition des classes et des conforts associés
        $matrix = [
            'ordinaire' => [
                'Bagages',
                'Sièges inclinables',
                'USB',
            ],
            'vip' => [
                'Climatisation',
                'Wi‑Fi',
                'Prise 220V',
                'USB',
                'Sièges inclinables',
                'Toilettes',
                'TV',
                'Collation',
                'Espace jambes',
                'Bagages',
            ],
        ];

        foreach ($matrix as $className => $confortTitles) {
            $classe = Classe::firstOrCreate(
                ['name' => $className],
                [
                    'description' => $className === 'vip' ? 'Confort supérieur' : 'Service standard',
                    'user_id' => $user?->id,
                ]
            );

            $confortIds = Confort::whereIn('title', $confortTitles)->pluck('id')->all();
            if (! empty($confortIds)) {
                $classe->conforts()->syncWithoutDetaching($confortIds);
            }
        }
    }
}
