<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('personnels', function (Blueprint $table) {
        $table->id();
        $table->string('nom');
        $table->string('prenom'); // <= vérifie si cette ligne existe
        $table->string('matricule');
        $table->string('contact');

        //Relations
        //$table->foreignId('grade_id')->constrained()->onDelete('cascade');

        $table->foreignId('grade_id')->constrained('grades')->cascadeOnDelete();
        $table->foreignId('fonction_id')->nullable()->constrained('fonctions')->nullOnDelete();
        $table->foreignId('peloton_id')->nullable()->constrained('pelotons')->nullOnDelete();
        //$table->foreignId('fonction_id')->constrained()->onDelete('cascade');
        //$table->foreignId('peloton_id')->constrained()->onDelete('cascade');

        $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('personnels');
    }
};
