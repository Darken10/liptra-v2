<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ville;
use App\Models\Gare;
use App\Models\User;

class GaresBurkinaSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::orderBy('id')->first();

        $data = [
            'Ouagadougou' => ['Gare Routière de Ouagadougou', 'Gare Est de Ouaga'],
            'Bobo-Dioulasso' => ['Gare Routière de Bobo', 'Gare Ouest de Bobo'],
            'Koudougou' => ['Gare de Koudougou'],
            'Kaya' => ['Gare de Kaya'],
            'Tenkodogo' => ['Gare de Tenkodogo'],
            'Fada N’Gourma' => ['Gare de Fada N’Gourma'],
            'Ouahigouya' => ['Gare de Ouahigouya'],
            'Dédougou' => ['Gare de Dédougou'],
            'Banfora' => ['Gare de Banfora'],
            'Gaoua' => ['Gare de Gaoua'],
            'Ziniaré' => ['Gare de Ziniaré'],
            'Dori' => ['Gare de Dori'],
            'Houndé' => ['Gare de Houndé'],
            'Nouna' => ['Gare de Nouna'],
            'Koupéla' => ['Gare de Koupéla'],
            'Manga' => ['Gare de Manga'],
        ];

        foreach ($data as $villeName => $gares) {
            $ville = Ville::where('name', $villeName)->first();
            if (! $ville) {
                continue;
            }
            foreach ($gares as $gareName) {
                Gare::firstOrCreate(
                    [
                        'name' => $gareName,
                        'ville_id' => $ville->id,
                    ],
                    [
                        'lat' => null,
                        'lng' => null,
                        'status' => 'Actif',
                        'user_id' => $user?->id,
                        'compagnie_id' => null,
                    ]
                );
            }
        }
    }
}
