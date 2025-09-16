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
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();        // LCL, CEN, CNE, etc.
            $table->string('libelle');               // Lieutenant-colonel, Commandant...
            $table->unsignedTinyInteger('ordre');    // pour tri
            $table->unsignedTinyInteger('rang');     // 1 à 5
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
