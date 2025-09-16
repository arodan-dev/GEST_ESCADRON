<?php

namespace App\Http\Controllers;

use App\Models\Avertissement;
use Illuminate\Http\Request;

class AvertissementController extends Controller
{
    public function index()
    {
        $avertissements = Avertissement::all();
        return view('personnels.partials.avertissement', compact('avertissements'));
    }

    public function create()
    {
        return view('personnels.partials.avertissementEdit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero_avertissement' => 'nullable|string',
            'date' => 'nullable|date',
            'motif_avertissement' => 'required|string|max:255',
            'libelle_avertissement' => 'nullable|string',
        ]);

        $data = $request->all();
        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')->store('avertissements', 'public');
        }

        Avertissement::create($data);
        return redirect()->back()->with('success', 'Avertissement ajouté.');
    }

    public function edit(Avertissement $avertissement)
    {
        return view('personnels.partials.avertissementEdit', compact('avertissement'));
    }

    public function update(Request $request, Avertissement $avertissement)
    {
        $request->validate([
            'numero_avertissement' => 'nullable|string',
            'date' => 'nullable|date',
            'motif_avertissement' => 'required|string|max:255',
            'libelle_avertissement' => 'nullable|string',
        ]);

        $data = $request->all();
        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')->store('avertissements', 'public');
        }

        $avertissement->update($data);
        return redirect()->back()->with('success', 'Avertissement mis à jour.');
    }

    public function destroy(Avertissement $avertissement)
    {
        $avertissement->delete();
        return redirect()->back()->with('success', 'Avertissement supprimé.');
    }
}
