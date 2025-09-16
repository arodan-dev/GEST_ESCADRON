<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fonction;

class FonctionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fonctions = [
            ['libelle' => "Commandant d'unité", 'abr' => 'CDT D\'UNITE'],
            ['libelle' => "Adjoint commandant d'unité", 'abr' => 'ADJOINT CDT D\'UNITE'],
            ['libelle' => "Commandant peloton", 'abr' => 'CDT PELOTON'],
            ['libelle' => "Adjoint commandant peloton", 'abr' => 'ADJOINT CDT PELOTON'],
            ['libelle' => "Chef secrétaire", 'abr' => 'CHEF SECRETAIRE'],
            ['libelle' => "Adjoint chef secrétaire", 'abr' => 'ADJOINT CHEF SECRETAIRE'],
            ['libelle' => "Secrétaire", 'abr' => 'SECRETAIRE'],
            ['libelle' => "Chef service général", 'abr' => 'CHEF SCE GENERAL'],
            ['libelle' => "Service général", 'abr' => 'SCE GENERAL'],
            ['libelle' => "Chef service casernement", 'abr' => 'CHEF SCE CASERNEMENT'],
            ['libelle' => "Service casernement", 'abr' => 'SCE CASERNEMENT'],
            ['libelle' => "Chef service TAM", 'abr' => 'CHEF SCE TAM'],
            ['libelle' => "Service TAM", 'abr' => 'SCE TAM'],
            ['libelle' => "Chef foyer", 'abr' => 'CHEF FOYER'],
            ['libelle' => "Foyer", 'abr' => 'FOYER'],
            ['libelle' => "Chef service auto", 'abr' => 'CHEF SCE AUTO'],
            ['libelle' => "Chef soutien technique", 'abr' => 'CHEF SCE TECHNIQUE'],
            ['libelle' => "Chef soute", 'abr' => 'CHEF SOUTE'],
            ['libelle' => "Soutier", 'abr' => 'SOUTIER'],
            ['libelle' => "Conducteur", 'abr' => 'CONDUCTEUR'],
            ['libelle' => "Informaticien", 'abr' => 'INFORMATICIEN'],
            ['libelle' => "Bureau logistique", 'abr' => 'BUR LOG'],
            ['libelle' => "Bureau ressources humaines", 'abr' => 'BUR RH'],
            ['libelle' => "Bureau division organisation emploi", 'abr' => 'BUR DOE'],
            ['libelle' => "Chef station radio", 'abr' => 'CHEF STATION RADIO'],
            ['libelle' => "Operateur radio", 'abr' => 'OPERATEUR RADIO'],
        ];

        foreach ($fonctions as $fonction) {
            Fonction::updateOrCreate(['libelle' => $fonction['libelle']], $fonction);
        }
    }
}
