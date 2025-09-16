<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notation extends Model
{
    use HasFactory;

    protected $fillable = [
        'personnel_id','annee_notation','periode_notation',
        'fonction_notation','niveau_notation','appreciation_notation'
    ];

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}
