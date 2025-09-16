<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DiplomeMilitaire;
use Illuminate\Support\Facades\Storage;

class DiplomeMilitaireController extends Controller
{
    /**
     * Afficher tous les diplômes militaires (optionnel)
     */
    public function index()
    {
        $diplomes = DiplomeMilitaire::all();
        return view('personnels.partials.diplomesMilitairesList', compact('diplomes'));
    }

    /**
     * Formulaire pour éditer un diplôme militaire
     */
    public function edit($id)
    {
        $diplome = DiplomeMilitaire::findOrFail($id);
        return view('personnels.partials.diplomeMilitaireEdit', compact('diplome'));
    }

    /**
     * Mettre à jour un diplôme militaire
     */
    public function update(Request $request, $id)
    {
        $diplome = DiplomeMilitaire::findOrFail($id);

        $request->validate([
            'libelle' => 'required|string|max:255',
            'matricule' => 'required|string|max:50',
            'structure_formation' => 'nullable|string|max:255',
            'date_obtention' => 'nullable|date',
            'observation' => 'nullable|string|max:255',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $diplome->update([
            'libelle' => $request->libelle,
            'matricule' => $request->matricule,
            'structure_formation' => $request->structure_formation,
            'date_obtention' => $request->date_obtention,
            'observation' => $request->observation,
        ]);

        // Gestion du fichier PDF
        if ($request->hasFile('fichier_pdf')) {
            // Supprimer l'ancien fichier si existant
            if ($diplome->fichier_pdf && Storage::disk('public')->exists($diplome->fichier_pdf)) {
                Storage::disk('public')->delete($diplome->fichier_pdf);
            }

            $path = $request->file('fichier_pdf')->store('diplomes_militaires', 'public');
            $diplome->fichier_pdf = $path;
            $diplome->save();
        }

        return redirect()->route('personnels.editInfosPro', $diplome->personnel_id)
                         ->with('success', 'Diplôme militaire mis à jour avec succès.');
    }

    /**
     * Supprimer un diplôme militaire
     */
    public function destroy($id)
    {
        $diplome = DiplomeMilitaire::findOrFail($id);

        // Supprimer le fichier PDF si existant
        if ($diplome->fichier_pdf && Storage::disk('public')->exists($diplome->fichier_pdf)) {
            Storage::disk('public')->delete($diplome->fichier_pdf);
        }

        $diplome->delete();

        return back()->with('success', 'Diplôme militaire supprimé avec succès.');
    }
}
