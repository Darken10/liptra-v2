<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Statut;

class StatutsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Actif', 'Inactif'] as $name) {
            Statut::firstOrCreate(['name' => $name]);
        }
    }
}
