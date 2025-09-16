<?php

namespace App\Http\Controllers;

use App\Models\Unite;
use Illuminate\Http\Request;

class UniteController extends Controller
{
    public function index()
    {
        $unites = Unite::all();
        return view('personnels.partials.unite', compact('unites'));
    }

    public function create()
    {
        return view('personnels.partials.uniteEdit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle_unite' => 'required|string|max:255',
            'fonction' => 'nullable|string|max:255',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
        ]);

        Unite::create($request->all());
        return redirect()->back()->with('success', 'Unité ajoutée.');
    }

    public function edit(Unite $unite)
    {
        return view('personnels.partials.uniteEdit', compact('unite'));
    }

    public function update(Request $request, Unite $unite)
    {
        $request->validate([
            'libelle_unite' => 'required|string|max:255',
            'fonction' => 'nullable|string|max:255',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
        ]);

        $unite->update($request->all());
        return redirect()->back()->with('success', 'Unité mise à jour.');
    }

    public function destroy(Unite $unite)
    {
        $unite->delete();
        return redirect()->back()->with('success', 'Unité supprimée.');
    }
}
