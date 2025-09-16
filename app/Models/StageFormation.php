<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StageFormation extends Model
{
    use HasFactory;

    protected $table = 'stages_formations'; // <--- ici on force le nom exact de la table

    protected $fillable = ['personnel_id', 'libelle_stage_formation','structure_formation','date_debut','date_fin'];

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}

