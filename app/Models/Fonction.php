<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fonction extends Model
{
    protected $fillable = ['libelle'];

    public function personnels()
    {
        return $this->hasMany(Personnel::class);
    }
}
