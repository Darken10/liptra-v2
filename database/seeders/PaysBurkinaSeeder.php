<?php

namespace Database\Seeders;

use App\Models\Pays;
use Illuminate\Database\Seeder;

class PaysBurkinaSeeder extends Seeder
{
    public function run(): void
    {
        Pays::firstOrCreate(
            ['iso2' => 'BF'],
            [
                'name' => 'Burkina Faso',
                'money' => 'XOF',
                'identity_number' => '226',
            ]
        );
    }
}
