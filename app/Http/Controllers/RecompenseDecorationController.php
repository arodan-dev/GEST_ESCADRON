<?php

namespace App\Http\Controllers;

use App\Models\RecompenseDecoration;
use Illuminate\Http\Request;

class RecompenseDecorationController extends Controller
{
    public function index()
    {
        $recompenses = RecompenseDecoration::all();
        return view('personnels.partials.recompenseDecoration', compact('recompenses'));
    }

    public function create()
    {
        return view('personnels.partials.recompenseDecorationEdit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle_recompense_decoration' => 'required|string|max:255',
            'motif_recompense_decoration' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'date' => 'nullable|date',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')->store('recompenses', 'public');
        }

        RecompenseDecoration::create($data);
        return redirect()->back()->with('success', 'Récompense ou décoration ajoutée.');
    }

    public function edit(RecompenseDecoration $recompenseDecoration)
    {
        return view('personnels.partials.recompenseDecorationEdit', compact('recompenseDecoration'));
    }

    public function update(Request $request, RecompenseDecoration $recompenseDecoration)
    {
        $request->validate([
            'libelle_recompense_decoration' => 'required|string|max:255',
            'motif_recompense_decoration' => 'nullable|string|max:255',
            'type_recompense_decoration' => 'nullable|string|max:255',
            'date_recompense_decoration' => 'nullable|date',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')->store('recompenses', 'public');
        }

        $recompenseDecoration->update($data);
        return redirect()->back()->with('success', 'Récompense ou décoration mise à jour.');
    }

    public function destroy(RecompenseDecoration $recompenseDecoration)
    {
        $recompenseDecoration->delete();
        return redirect()->back()->with('success', 'Récompense ou décoration supprimée.');
    }
}
