<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unite extends Model
{
    use HasFactory;

    protected $fillable = ['personnel_id', 'libelle_unite','fonction','date_debut','date_fin'];

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}

