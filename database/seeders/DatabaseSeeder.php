<?php

namespace Database\Seeders;

use App\Models\User;
use App\Enums\SexeUser;
use App\Enums\UserRole;
use App\Enums\StatutUser;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::updateOrCreate(
            ['email' => 'darken@darken.com'],
            [
                'role' => UserRole::SuperAdmin->value,
                'statut' => StatutUser::Active->value,
                'first_name' => 'Darken',
                'last_name' => 'Darken',
                'name' => 'Darken Darken',
                'password' => 'password',
                'phone' => '1234567890',
                'sexe' => SexeUser::Homme->value,
            ]
        );

        User::updateOrCreate(
            ['email' => 'darken@admin.com'],
            [
                'role' => UserRole::AdminCompagnie->value,
                'statut' => StatutUser::Active->value,
                'first_name' => 'Darken',
                'last_name' => 'Darken',
                'name' => 'Darken Darken',
                'password' => 'password',
                'phone' => '1234567890',
                'sexe' => SexeUser::Homme->value,
            ]
        );

        // Données de référence
        $this->call([
            ConfortsSeeder::class,
            ClassesSeeder::class,
        ]);

        // Burkina Faso geo + gares
        $this->call([
            PaysBurkinaSeeder::class,
            RegionBurkinaSeeder::class,
            StatutsSeeder::class,
            VillesBurkinaSeeder::class,
            GaresBurkinaSeeder::class,
        ]);
    }
}
