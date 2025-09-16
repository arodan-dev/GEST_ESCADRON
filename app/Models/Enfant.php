<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enfant extends Model
{
    protected $fillable = [
        'personnel_id','nom','prenom','date_naissance','lieu_naissance','numero_extrait','fichier_pdf_extrait'
    ];
    public function personnel() { return $this->belongsTo(Personnel::class); }
}
