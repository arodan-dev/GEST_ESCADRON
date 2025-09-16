<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stages_formations', function (Blueprint $table) {
            $table->id();

            // Si tu veux garder un lien avec un catalogue supprimé, on met juste une colonne nullable
            //$table->unsignedBigInteger('stage_catalogue_id')->nullable();

            $table->unsignedBigInteger('personnel_id'); // Référence au personnel
            $table->string('libelle_stage_formation')->nullable();
            $table->string('lieu_stage_formation')->nullable();
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->string('fichier_pdf')->nullable();

            $table->timestamps();

            // Relation avec personnel
            $table->foreign('personnel_id')
                  ->references('id')
                  ->on('personnels')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stages_formations');
    }
};
