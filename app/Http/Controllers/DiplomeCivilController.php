<?php

namespace App\Http\Controllers;

use App\Models\DiplomeCivil;
use Illuminate\Http\Request;

class DiplomeCivilController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'libelle_diplome' => 'required|string|max:255',
            'option' => 'nullable|string|max:255',
            'date_obtention' => 'nullable|date',
            'observation' => 'nullable|string|max:255',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')->store('diplomes_civils', 'public');
        }

        DiplomeCivil::create($data);
        return back()->with('success', 'Diplôme civil ajouté.');
    }

    public function edit(DiplomeCivil $diplomeCivil)
    {
        return view('personnels.partials.diplomeCivilEdit', compact('diplomeCivil'));
    }

    public function update(Request $request, DiplomeCivil $diplomeCivil)
    {
        $data = $request->validate([
            'libelle_diplome' => 'required|string|max:255',
            'option' => 'nullable|string|max:255',
            'date_obtention' => 'nullable|date',
            'observation' => 'nullable|string|max:255',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')->store('diplomes_civils', 'public');
        }

        $diplomeCivil->update($data);
        return back()->with('success', 'Diplôme civil mis à jour.');
    }

    public function destroy(DiplomeCivil $diplomeCivil)
    {
        $diplomeCivil->delete();
        return back()->with('success', 'Diplôme civil supprimé.');
    }
}
