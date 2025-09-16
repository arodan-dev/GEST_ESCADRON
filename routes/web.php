<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    PersonnelController,
    DiplomeMilitaireController
};

// --------------------- PERSONNELS ---------------------
Route::middleware(['auth', 'admin'])->group(function () {

    // Route SHOW explicite avec paramètre clair
    Route::get('personnels/{personnel}', [PersonnelController::class, 'show'])->name('personnels.show');

    // Autres routes CRUD personnels (si besoin)
    Route::resource('personnels', PersonnelController::class)->except(['show']);

    // --------------------- DIPLOMES MILITAIRES ---------------------
    Route::prefix('diplomes_militaires')->name('diplomes_militaires.')->group(function() {
        Route::get('/', [DiplomeMilitaireController::class, 'index'])->name('index');
        Route::get('{diplome_militaire}/edit', [DiplomeMilitaireController::class, 'edit'])->name('edit');
        Route::put('{diplome_militaire}', [DiplomeMilitaireController::class, 'update'])->name('update');
        Route::delete('{diplome_militaire}', [DiplomeMilitaireController::class, 'destroy'])->name('destroy');
    });
});
