<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Peloton;

class PelotonSeeder extends Seeder
{
    public function run(): void
    {
        $pelotons = [
            ['libelle' => 'Peloton 1', 'abr' => 'P.1'],
            ['libelle' => 'Peloton 2', 'abr' => 'P.2'],
            ['libelle' => 'Peloton 3', 'abr' => 'P.3'],
            ['libelle' => 'Peloton Intervention', 'abr' => 'P.I'],
            ['libelle' => 'Peloton Hors rang', 'abr' => 'P.H.R'],
        ];

        foreach ($pelotons as $peloton) {
            Peloton::updateOrCreate(['libelle' => $peloton['libelle']], $peloton);
        }
    }
}
