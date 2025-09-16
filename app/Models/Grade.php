<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = ['code', 'libelle', 'ordre', 'rang'];

    public function getRangLabelAttribute()
    {
        return match ($this->rang) {
            1 => 'Officier général',
            2 => 'Officier supérieur',
            3 => 'Officier subalterne',
            4 => 'Sous-officier supérieur',
            5 => 'Sous-officier subalterne',
            default => 'Inconnu',
        };
    }
}
