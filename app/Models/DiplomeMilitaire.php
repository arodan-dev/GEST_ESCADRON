<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiplomeMilitaire extends Model
{
    protected $table = 'diplome_militaire'; // nom exact de la table dans la BDD

    protected $fillable = [
        'personnel_id',
        'diplome',
        'matricule',
        'structure_formation',
        'date_obtention',
        'observation',
        'message_diplome_militaire',
        'fichier_pdf',
    ];

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}
