<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('situation_matrimoniale', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_id')->constrained('personnels')->onDelete('cascade');
            $table->enum('etat', ['Célibataire', 'Marié'])->default('Célibataire');
            $table->string('nom_conjoint')->nullable();
            $table->string('prenom_conjoint')->nullable();
            $table->string('contacts_conjoint')->nullable();
            $table->date('date_mariage')->nullable();           // seulement si marié
            $table->string('lieu_mariage')->nullable();         // seulement si marié
            $table->string('numero_acte_mariage')->nullable();  // seulement si marié
            $table->string('fichier_pdf_acte')->nullable();     // seulement si marié
            $table->timestamps();
        });
    }

};
