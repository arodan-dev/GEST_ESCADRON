<?php

namespace App\Http\Controllers;

use App\Models\Notation;
use Illuminate\Http\Request;

class NotationController extends Controller
{
    public function index()
    {
        $notations = Notation::all();
        return view('personnels.partials.notation', compact('notations'));
    }

    public function create()
    {
        return view('personnels.partials.notationEdit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'annee_notation' => 'required|integer',
            'periode_notation' => 'nullable|string|max:25',
            'fonction_notation' => 'required|max:20',
            'niveau_general' => 'nullable|string',
            'appreciation_notation' => 'required|string',

        ]);

        Notation::create($request->all());
        return redirect()->back()->with('success', 'Notation ajoutée.');
    }

    public function edit(Notation $notation)
    {
        return view('personnels.partials.notationEdit', compact('notation'));
    }

    public function update(Request $request, Notation $notation)
    {
        $request->validate([
           'annee_notation' => 'required|integer',
            'periode_notation' => 'nullable|string|max:25',
            'fonction_notation' => 'required|max:20',
            'niveau_general' => 'nullable|string',
            'appreciation_notation' => 'required|string',
        ]);

        $notation->update($request->all());
        return redirect()->back()->with('success', 'Notation mise à jour.');
    }

    public function destroy(Notation $notation)
    {
        $notation->delete();
        return redirect()->back()->with('success', 'Notation supprimée.');
    }
}
