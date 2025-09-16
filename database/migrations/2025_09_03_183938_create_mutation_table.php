<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mutation', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('personnel_id');
            $table->string('num_message_mut')->nullable();
            $table->date('date_message_mut')->nullable();
            $table->string('num_message_dispo')->nullable();
            $table->date('date_message_dispo')->nullable();
            $table->string('lieu_mutation')->nullable();
            $table->string('fichier_pdf')->nullable();
            $table->timestamps();

            $table->foreign('personnel_id')
                  ->references('id')
                  ->on('personnels')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutation');
    }

};
