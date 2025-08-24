<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Confort;
use App\Models\User;

class ConfortsSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::orderBy('id')->first();

        $items = [
            ['title' => 'Climatisation', 'description' => 'Bus climatisé'],
            ['title' => 'Wi‑Fi', 'description' => 'Connexion internet à bord'],
            ['title' => 'Prise 220V', 'description' => 'Prises électriques disponibles'],
            ['title' => 'USB', 'description' => 'Ports USB pour recharge'],
            ['title' => 'Sièges inclinables', 'description' => 'Sièges réglables et confortables'],
            ['title' => 'Toilettes', 'description' => 'Toilettes à bord'],
            ['title' => 'TV', 'description' => 'Écrans TV/Divertissements'],
            ['title' => 'Collation', 'description' => 'Snacks/boissons'],
            ['title' => 'Espace jambes', 'description' => 'Plus d’espace pour les jambes'],
            ['title' => 'Bagages', 'description' => 'Soute et porte‑bagages'],
        ];

        foreach ($items as $c) {
            Confort::firstOrCreate(
                ['title' => $c['title']],
                [
                    'description' => $c['description'] ?? null,
                    'user_id' => $user?->id,
                ]
            );
        }
    }
}
