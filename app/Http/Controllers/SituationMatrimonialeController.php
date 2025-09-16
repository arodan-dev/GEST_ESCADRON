<?php

namespace App\Http\Controllers;

use App\Models\SituationMatrimoniale;
use Illuminate\Http\Request;

class SituationMatrimonialeController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'etat_situation_matrimoniale' => 'required|string|max:255',
            'nom_conjoint' => 'nullable|string|max:255',
            'prenom_conjoint' => 'nullable|string|max:255',
            'contact_conjoint' => 'nullable|string|max:50',
            'date_mariage' => 'nullable|date',
            'lieu_mariage' => 'nullable|string|max:255',
            'numero_acte_mariage' => 'nullable|string|max:255',
            'fichier_pdf_acte' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('fichier_pdf_acte')) {
            $data['fichier_pdf_acte'] = $request->file('fichier_pdf_acte')->store('situations', 'public');
        }

        SituationMatrimoniale::create($data);
        return back()->with('success', 'Situation matrimoniale ajoutée.');
    }

    public function edit(SituationMatrimoniale $situationMatrimoniale)
    {
        return view('personnels.partials.situationMatrimonialeEdit', compact('situationMatrimoniale'));
    }

    public function update(Request $request, SituationMatrimoniale $situationMatrimoniale)
    {
        $data = $request->validate([
            'etat_situation_matrimoniale' => 'required|string|max:255',
            'nom_conjoint' => 'nullable|string|max:255',
            'prenom_conjoint' => 'nullable|string|max:255',
            'contact_conjoint' => 'nullable|string|max:50',
            'date_mariage' => 'nullable|date',
            'lieu_mariage' => 'nullable|string|max:255',
            'numero_acte_mariage' => 'nullable|string|max:255',
            'fichier_pdf_acte' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('fichier_pdf_acte')) {
            $data['fichier_pdf_acte'] = $request->file('fichier_pdf_acte')->store('situations', 'public');
        }

        $situationMatrimoniale->update($data);
        return back()->with('success', 'Situation matrimoniale mise à jour.');
    }

    public function destroy(SituationMatrimoniale $situationMatrimoniale)
    {
        $situationMatrimoniale->delete();
        return back()->with('success', 'Situation matrimoniale supprimée.');
    }
}
