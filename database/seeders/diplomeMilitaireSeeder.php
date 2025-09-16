<?php

use App\Models\DiplomeMilitaire;
use Illuminate\Database\Seeder;

class DiplomeMilitaireSeeder extends Seeder
{
    public function run()
    {
        \App\Models\DiplomeMilitaire::create([
            'personnel_id' => 1,
            'libelle' => 'Brevet de base',
            'matricule' => '12345',
            'structure_formation' => 'École Militaire X',
            'date_obtention' => '2020-06-15',
            'observation' => 'Aucun',
            'message_diplome_militaire' => 'Stage réussi',
            'fichier_pdf' => null,
        ]);

        \App\Models\DiplomeMilitaire::create([
            'personnel_id' => 1,
            'libelle' => 'Stage avancé',
            'matricule' => '12345',
            'structure_formation' => 'École Militaire Y',
            'date_obtention' => '2021-08-20',
            'observation' => 'Très bien',
            'message_diplome_militaire' => 'Mention honorable',
            'fichier_pdf' => null,
        ]);
    }

}

