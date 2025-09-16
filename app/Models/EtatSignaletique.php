<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EtatSignaletique extends Model
{
    use HasFactory;

    protected $table = 'etat_signaletique';

    protected $fillable = [
        'photo',
        'nom',
        'prenom',
        'sexe',
        'date_naissance',
        'lieu_naissance',
        'nationalite',
        'contact',
        'groupe_sanguin',
        'taille',
        'poids',
        'religion',
        'numero_cni',
        'numero_permis_civil',
        'nom_pere',
        'contact_pere',
        'nom_mere',
        'contact_mere',
        'statut',
        'grade',
        'matricule',
        'fonction',
        'peloton',
        'ecole_formation',
        'date_debut_carrierre',
        'date_fin_carriere',
        'specialite',
        'numero_permis_militaire',
        'nom_conjoint',
        'prenom_conjoint',
        'contact_conjoint',
        'date_mariage',
        'lieu_mariage',
        'numero_acte_mariage',
        'fichier_pdf_acte_mariage',

        'enfants',
        'contacts_urgence',
        'diplomes_civil',
        'diplomes_militaire',
        'mutations_unite_actuelle',
        'recompenses_decoration',
        'stages_formation',
        'unites',
        'punitions',
        'notation',
        'avertissements',

    ];

    // Casts pour gérer les colonnes JSON
    protected $casts = [
        'enfants' => 'array',
        'contacts_urgence' => 'array',
        'diplomes_civil' => 'array',
        'diplomes_militaire',
        'recompenses_decoration' => 'array',
        'stages' => 'array',
        'unites' => 'array',
        'punitions' => 'array',
        'notations' => 'array',
        'avertissements' => 'array',
        'mutation_unite_actuelle' => 'array',
    ];

    // Relation avec le personnel
    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }
}
