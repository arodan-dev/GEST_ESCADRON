<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Grade;
use App\Models\Fonction;
use App\Models\Peloton;
use App\Models\SituationMatrimoniale;
use App\Models\Mutation;
use App\Models\Unite;
use App\Models\StageFormation;
use App\Models\RecompenseDecoration;
use App\Models\Punition;
use App\Models\Diplome;
use App\Models\Notation;
use App\Models\Avertissement;
use App\Models\Enfant;

class Personnel extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom','prenom','sexe','date_naissance','lieu_naissance','nationalite','etat_civil','nombre_enfants',
        'adresse','contact','groupe_sanguin','taille','poids','cni','permis','passeport',
        'grade_id','fonction_id','peloton_id','matricule','date_incorporation','date_retraite',
        'num_message_dispo','statut','specialites','observations'
    ];

    // Relations personnelles
    public function situationMatrimoniale()
    {
        return $this->hasMany(SituationMatrimoniale::class);
    }

    public function enfants()
    {
        return $this->hasMany(Enfant::class);
    }

    // Relations professionnelles
    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function fonction()
    {
        return $this->belongsTo(Fonction::class);
    }

    public function peloton()
    {
        return $this->belongsTo(Peloton::class);
    }

    public function mutation()
    {
        return $this->hasMany(Mutation::class, 'personnel_id', 'id');
    }

    public function unites()
    {
        return $this->hasMany(Unite::class);
    }

    public function stagesFormations()
    {
        return $this->hasMany(StageFormation::class);
    }

    public function recompensesDecorations()
    {
        return $this->hasMany(RecompenseDecoration::class);
    }

    public function punitions()
    {
        return $this->hasMany(Punition::class);
    }

    public function diplomes()
    {
        return $this->hasMany(Diplome::class)->orderByDesc('date_message')->orderByDesc('id');
    }


    public function notations()
    {
        return $this->hasMany(Notation::class);
    }

    public function avertissements()
    {
        return $this->hasMany(Avertissement::class);
    }

    public function contactsUrgence()
    {
        return $this->hasMany(ContactUrgence::class);
    }

    public function diplomesCivils()
    {
        return $this->hasMany(DiplomeCivil::class);
    }

    public function diplomesMilitaires()
    {
        return $this->hasMany(DiplomeMilitaire::class);
    }
}
