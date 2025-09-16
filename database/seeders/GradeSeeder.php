<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grade;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        $grades = [
            ['code' => 'LCL', 'libelle' => 'Lieutenant-colonel',   'ordre' => 1, 'rang' => 2],
            ['code' => 'CEN', 'libelle' => 'Commandant',           'ordre' => 2, 'rang' => 2],
            ['code' => 'CNE', 'libelle' => 'Capitaine',            'ordre' => 3, 'rang' => 3],
            ['code' => 'LTN', 'libelle' => 'Lieutenant',           'ordre' => 4, 'rang' => 3],
            ['code' => 'SLT', 'libelle' => 'Sous-lieutenant',      'ordre' => 5, 'rang' => 3],
            ['code' => 'ACM', 'libelle' => 'Adjudant-chef major',  'ordre' => 6, 'rang' => 4],
            ['code' => 'ADC', 'libelle' => 'Adjudant-chef',        'ordre' => 7, 'rang' => 4],
            ['code' => 'ADJ', 'libelle' => 'Adjudant',             'ordre' => 8, 'rang' => 4],
            ['code' => 'MDC', 'libelle' => 'Maréchal des logis-chef','ordre' => 9,'rang' => 5],
            ['code' => 'MDL', 'libelle' => 'Maréchal des logis',   'ordre' => 10, 'rang' => 5],
            ['code' => 'ESO', 'libelle' => 'Élève sous-officier',  'ordre' => 11, 'rang' => 5],
        ];

        foreach ($grades as $grade) {
            Grade::updateOrCreate(['code' => $grade['code']], $grade);
        }
    }
}
