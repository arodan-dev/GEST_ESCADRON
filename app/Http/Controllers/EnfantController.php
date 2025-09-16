<?php

namespace App\Http\Controllers;

use App\Models\Enfant;
use Illuminate\Http\Request;

class EnfantController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'nullable|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'sexe' => 'nullable|string|max:10',
            'numero_extrait' => 'nullable|string|max:255',
            'fichier_pdf_extrait' => 'nullable|string|max:255',
        ]);

        Enfant::create($data);
        return back()->with('success', 'Enfant ajouté.');
    }

    public function edit(Enfant $enfant)
    {
        return view('personnels.partials.enfantEdit', compact('enfant'));
    }

    public function update(Request $request, Enfant $enfant)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'nullable|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'sexe' => 'nullable|string|max:10',
            'numero_extrait' => 'nullable|string|max:255',
            'fichier_pdf_extrait' => 'nullable|string|max:255',
        ]);

        $enfant->update($data);
        return back()->with('success', 'Enfant mis à jour.');
    }

    public function destroy(Enfant $enfant)
    {
        $enfant->delete();
        return back()->with('success', 'Enfant supprimé.');
    }
}
