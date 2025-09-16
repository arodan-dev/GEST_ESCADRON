<?php

namespace App\Http\Controllers;

use App\Models\Punition;
use Illuminate\Http\Request;

class PunitionController extends Controller
{
    public function index()
    {
        $punitions = Punition::all();
        return view('personnels.partials.punition', compact('punitions'));
    }

    public function create()
    {
        return view('personnels.partials.punitionEdit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'num_punition' => 'required|string|max:255',
            'date_punition' => 'nullable|date',
            'motif' => 'required|string|max:255',
            'libelle_punition' => 'required|string|max:500',
            'jours_arret_rigueur' => 'nullable|string|max:255',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')->store('punitions', 'public');
        }

        Punition::create($data);
        return redirect()->back()->with('success', 'Punition ajoutée.');
    }

    public function edit(Punition $punition)
    {
        return view('personnels.partials.punitionEdit', compact('punition'));
    }

    public function update(Request $request, Punition $punition)
    {
        $request->validate([
            'num_punition' => 'required|string|max:255',
            'date_punition' => 'nullable|date',
            'motif' => 'required|string|max:255',
            'libelle_punition' => 'required|string|max:500',
            'jours_arret_rigueur' => 'nullable|string|max:255',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')->store('punitions', 'public');
        }

        $punition->update($data);
        return redirect()->back()->with('success', 'Punition mise à jour.');
    }

    public function destroy(Punition $punition)
    {
        $punition->delete();
        return redirect()->back()->with('success', 'Punition supprimée.');
    }
}
