<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\Ville;

class VillesBurkinaSeeder extends Seeder
{
    public function run(): void
    {
        // Carte région -> villes principales
        $data = [
            'Centre' => ['Ouagadougou'],
            'Hauts-Bassins' => ['Bobo-Dioulasso', 'Houndé'],
            'Boucle du Mouhoun' => ['Dédougou', 'Nouna'],
            'Cascades' => ['Banfora'],
            'Centre-Est' => ['Tenkodogo', 'Koupéla'],
            'Centre-Nord' => ['Kaya'],
            'Centre-Ouest' => ['Koudougou'],
            'Centre-Sud' => ['Manga'],
            'Est' => ['Fada N’Gourma'],
            'Nord' => ['Ouahigouya'],
            'Plateau-Central' => ['Ziniaré'],
            'Sahel' => ['Dori'],
            'Sud-Ouest' => ['Gaoua'],
        ];

        foreach ($data as $regionName => $cities) {
            $region = Region::where('name', $regionName)->first();
            if (! $region) {
                continue;
            }
            foreach ($cities as $city) {
                Ville::firstOrCreate([
                    'name' => $city,
                    'region_id' => $region->id,
                ]);
            }
        }
    }
}
