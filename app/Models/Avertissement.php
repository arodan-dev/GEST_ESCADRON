<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Avertissement extends Model
{
    use HasFactory;

    protected $fillable = [
        'personnel_id','numero_avertissement','libelle_avertissement','date_avertissement','motif'
    ];

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}

