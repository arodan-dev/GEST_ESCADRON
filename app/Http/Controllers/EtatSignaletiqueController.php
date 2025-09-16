<?php

namespace App\Http\Controllers;

use App\Models\EtatSignaletique;
use App\Models\Personnel;
use Illuminate\Http\Request;

class EtatSignaletiqueController extends Controller
{
    // INFOS PERSO
    public function editInfosPerso(Personnel $personnel) {
        return view('personnels.editInfosPerso', compact('personnel'));
    }

    public function updateInfosPerso(Request $request, Personnel $personnel) {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|string|max:10',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'nationalite' => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:255',
            'groupe_sanguin' => 'nullable|string|max:10',
            'taille' => 'nullable|numeric',
            'poids' => 'nullable|numeric',
            'religion' => 'nullable|string|max:255',
            'numero_cni' => 'nullable|string|max:50',
            'numero_permis_civil' => 'nullable|string|max:50',
            'nom_pere' => 'nullable|string|max:255',
            'contact_pere' => 'nullable|string|max:255',
            'nom_mere' => 'nullable|string|max:255',
            'contact_mere' => 'nullable|string|max:255',
        ]);

        $personnel->update($data);

        return redirect()->route('personnel.editInfosPerso', $personnel->id)
            ->with('success', 'Infos personnelles mises à jour.');
    }

    // INFOS PRO
    public function editInfosPro(Personnel $personnel) {
        return view('personnels.editInfosPro', compact('personnel'));
    }

    public function updateInfosPro(Request $request, Personnel $personnel) {
        $data = $request->validate([
            'statut' => 'nullable|string|max:255',
            'grade' => 'nullable|string|max:255',
            'matricule' => 'nullable|string|max:50',
            'fonction' => 'nullable|string|max:255',
            'peloton' => 'nullable|string|max:255',
            'ecole_formation' => 'nullable|string|max:255',
            'date_debut_carriere' => 'nullable|date',
            'date_fin_carriere' => 'nullable|date',
            'specialites' => 'nullable|string|max:255',
            'numero_permis_militaire' => 'nullable|string|max:50',
        ]);

        $personnel->update($data);

        return redirect()->route('personnel.editInfosPro', $personnel->id)
            ->with('success', 'Infos professionnelles mises à jour.');
    }

    // HISTORIQUE (pour afficher la vue générale)
    public function editHistorique(Personnel $personnel) {
        return view('personnels.editInfosHistorique', compact('personnel'));
    }

    public function updateHistorique(Request $request, Personnel $personnel) {
        // Si besoin, mettre ici la logique globale de mise à jour de plusieurs historiques
        return redirect()->route('personnel.editHistorique', $personnel->id)
            ->with('success', 'Historique mis à jour.');
    }
}
