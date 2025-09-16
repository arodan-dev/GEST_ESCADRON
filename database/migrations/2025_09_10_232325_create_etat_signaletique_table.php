<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etat_signaletique', function (Blueprint $table) {
            $table->id();

            // Relation avec le personnel
            $table->foreignId('personnel_id')->constrained('personnels')->onDelete('cascade');
            $table->string('photo')->nullable();

            // INFORMATIONS PERSONNELLES

            $table->string('nom')->nullable();
            $table->string('prenom')->nullable();
            $table->string('sexe')->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->string('nationalite')->nullable();
            $table->string('contact')->nullable();
            $table->string('groupe_sanguin')->nullable();
            $table->string('taille')->nullable();
            $table->string('poids')->nullable();
            $table->string('religion')->nullable();
            $table->string('numero_cni')->nullable();
            $table->string('numero_permis_civil')->nullable();
            $table->string('nom_pere')->nullable();
            $table->string('contact_pere')->nullable();
            $table->string('nom_mere')->nullable();
            $table->string('contact_mere')->nullable();

            //INFORMATIONS PROFESSIONNELLES

            $table->string('statut')->nullable();
            $table->string('grade')->nullable();
            $table->string('matricule')->nullable();
            $table->string('fonction')->nullable();
            $table->string('peloton')->nullable();
            $table->string('ecole_formation')->nullable();
            $table->date('date_debut_carrierre')->nullable();
            $table->date('date_fin_carriere')->nullable();
            $table->string('specialite')->nullable();
            $table->string('numero_permis_militaire')->nullable();


            // CONJOINT / SITUATION MATRIMONIALE
            $table->string('nom_conjoint')->nullable();
            $table->string('prenom_conjoint')->nullable();
            $table->string('contact_conjoint')->nullable();
            $table->date('date_mariage')->nullable();
            $table->string('lieu_mariage')->nullable();
            $table->string('numero_acte_mariage')->nullable();
            $table->string('fichier_pdf_acte_mariage')->nullable();

            // Accordéons JSON
            $table->json('enfants')->nullable();
            $table->json('contacts_urgence')->nullable();
            $table->json('recompenses')->nullable();
            $table->json('stages')->nullable();
            $table->json('unites')->nullable();
            $table->json('punitions')->nullable();
            $table->json('notations')->nullable();
            $table->json('avertissements')->nullable();
            $table->json('mutation_unite_actuelle')->nullable();
            $table->json('diplome_civil')->nullable();
            $table->json('diplome_militaire')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etat_signaletique');
    }
};
