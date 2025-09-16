<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Exemple user de test
        \App\Models\User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'), // mot de passe par défaut
            ]
        );

        // Appel des seeders
        $this->call([
            GradeSeeder::class,
            FonctionSeeder::class,
            PelotonSeeder::class,
            PersonnelSeeder::class, // tu peux le commenter si pas encore prêt
        ]);
    }
}
