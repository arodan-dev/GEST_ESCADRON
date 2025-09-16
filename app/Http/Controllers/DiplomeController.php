<?php

namespace App\Http\Controllers;

use App\Models\Diplome;
use Illuminate\Http\Request;

class DiplomeController extends Controller
{
    public function create(Request $request)
    {
        $personnel_id = $request->get('personnel_id');
        return view('personnels.partials.edit.diplome_create', compact('personnel_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'personnel_id' => 'required|exists:personnels,id',
            'libelle_diplome' => 'required|string|max:255',
            'numero_message' => 'nullable|string|max:255',
            'date_message' => 'nullable|date',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')->store('diplomes', 'public');
        }

        Diplome::create($data);

        return redirect()->back()->with('success', 'Diplôme ajouté avec succès');
    }

    public function edit(Diplome $diplome)
    {
        return view('personnels.partials.edit.diplome_edit', compact('diplome'));
    }

    public function update(Request $request, Diplome $diplome)
    {
        $request->validate([
            'libelle_diplome' => 'required|string|max:255',
            'numero_message' => 'nullable|string|max:255',
            'date_message' => 'nullable|date',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')->store('diplomes', 'public');
        }

        $diplome->update($data);

        return redirect()->back()->with('success', 'Diplôme mis à jour avec succès');
    }

    public function destroy(Diplome $diplome)
    {
        $diplome->delete();
        return redirect()->back()->with('success', 'Diplôme supprimé avec succès');
    }
}
