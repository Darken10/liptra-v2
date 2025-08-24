<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pays;
use App\Models\Region;

class RegionBurkinaSeeder extends Seeder
{
    public function run(): void
    {
        $pays = Pays::where('iso2', 'BF')->firstOrFail();

        $regions = [
            'Boucle du Mouhoun',
            'Cascades',
            'Centre',
            'Centre-Est',
            'Centre-Nord',
            'Centre-Ouest',
            'Centre-Sud',
            'Est',
            'Hauts-Bassins',
            'Nord',
            'Plateau-Central',
            'Sahel',
            'Sud-Ouest',
        ];

        foreach ($regions as $name) {
            Region::firstOrCreate([
                'name' => $name,
                'pays_id' => $pays->id,
            ]);
        }
    }
}
