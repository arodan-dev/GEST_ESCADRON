<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mutation extends Model
{
    use HasFactory;

    protected $table = 'mutation';

    protected $fillable = [
        'personnel_id',
        'num_message_mut',
        'date_message_mut',
        'num_message_dispo',
        'date_message_dispo',
        'lieu_mutation',
        'fichier_pdf',
    ];

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}
