<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('punitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_id')->constrained('personnels')->onDelete('cascade');
            $table->string('num_punition')->unique();
            $table->string('libelle_punition');
            $table->text('motif');
            $table->integer('jours_arret_rigueur')->nullable();
            $table->date('date_punition');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('punitions');
    }
};
