<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class SituationMatrimoniale extends Model
{
    protected $table = 'situation_matrimoniale';
    protected $fillable = [
        'personnel_id','etat','nom_conjoint','prenom_conjoint','contacts_conjoint',
        'date_mariage','lieu_mariage','numero_acte_mariage','fichier_pdf_acte'
    ];
    public function personnel() { return $this->belongsTo(Personnel::class); }
}

