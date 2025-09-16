<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diplome extends Model
{
    use HasFactory;

    protected $fillable = [
        'personnel_id',
        'libelle_diplome',
        'numero_message',
        'date_message',
        'fichier_pdf'
    ];

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}
