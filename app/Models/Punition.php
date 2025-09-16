<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Punition extends Model
{
    use HasFactory;

    protected $fillable = [
        'personnel_id','num_punition','libelle_punition','motif','jours_arret_rigueur','date_punition'
    ];

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}

