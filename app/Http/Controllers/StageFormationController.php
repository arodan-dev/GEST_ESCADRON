<?php

namespace App\Http\Controllers;

use App\Models\StageFormation;
use Illuminate\Http\Request;

class StageFormationController extends Controller
{
    public function index()
    {
        $stages = StageFormation::all();
        return view('personnels.partials.stageFormation', compact('stages'));
    }

    public function create()
    {
        return view('personnels.partials.stageFormationEdit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle_stage_formation' => 'required|string|max:255',
            'lieu_stage_formation' => 'nullable|string|max:255',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
        ]);

        StageFormation::create($request->all());
        return redirect()->back()->with('success', 'Stage ou formation ajouté.');
    }

    public function edit(StageFormation $stageFormation)
    {
        return view('personnels.partials.stageFormationEdit', compact('stageFormation'));
    }

    public function update(Request $request, StageFormation $stageFormation)
    {
        $request->validate([
            'libelle_stage_formation' => 'required|string|max:255',
            'structure_formation' => 'nullable|string|max:255',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
        ]);

        $stageFormation->update($request->all());
        return redirect()->back()->with('success', 'Stage ou formation mis à jour.');
    }

    public function destroy(StageFormation $stageFormation)
    {
        $stageFormation->delete();
        return redirect()->back()->with('success', 'Stage ou formation supprimé.');
    }
}
