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
        Schema::create('diplome_civils', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->nullable();
            $table->unsignedBigInteger('personnel_id');
            $table->string('diplome');
            $table->string('option')->nullable();
            $table->date('date_obtention')->nullable();
            $table->text('observation')->nullable();
            $table->string('fichier_pdf')->nullable();
            $table->timestamps();

            // clé étrangère vers la table personnels
            $table->foreign('personnel_id')
                  ->references('id')
                  ->on('personnels')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diplome_civils');
    }
};
