<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diplome_militaire', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_id')->constrained('personnels')->onDelete('cascade');
            $table->string('diplome');
            $table->string('matricule')->nullable();
            $table->string('structure_formation')->nullable();
            $table->date('date_obtention')->nullable();
            $table->text('observation')->nullable();
            $table->text('message_diplome_militaire')->nullable();
            $table->string('fichier_pdf')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diplome_militaire');
    }
};
