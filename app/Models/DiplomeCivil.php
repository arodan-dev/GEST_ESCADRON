<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DiplomeCivil extends Model
{
    protected $table = 'diplome_civil';
    protected $fillable = [
        'matricule',
        'personnel_id',
        'diplome',
        'option',
        'date_obtention',
        'observation',
        'fichier_pdf'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Génération automatique du matricule
            $model->matricule = 'DC-' . strtoupper(Str::random(6));
        });
    }

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}
