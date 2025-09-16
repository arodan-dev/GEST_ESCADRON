<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactUrgence extends Model
{
    use HasFactory;

    protected $table = 'contacts_urgence';

    protected $fillable = [
        'personnel_id',
        'nom_contact_urgence',
        'prenom_contact_urgence',
        'contact_urgence',
        'lieu_habitation',
    ];

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}
