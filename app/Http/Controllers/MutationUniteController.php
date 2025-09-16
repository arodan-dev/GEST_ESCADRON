<?php

namespace App\Http\Controllers;

use App\Models\Mutation;
use Illuminate\Http\Request;

class MutationController extends Controller
{
    public function index()
    {
        $mutations = Mutation::all();
        return view('personnels.partials.mutationUnite', compact('mutations'));
    }

    public function create()
    {
        return view('personnels.partials.mutationUniteEdit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'num_message_mut' => 'required|string|max:255',
            'date_message_mut' => 'required|date',
            'num_message_disp' => 'nullable|string|max:255',
            'date_message_disp' => 'nullable|date',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')->store('mutations', 'public');
        }

        Mutation::create($data);
        return redirect()->back()->with('success', 'Mutation enregistrée.');
    }

    public function edit(Mutation $mutation)
    {
        return view('personnels.partials.mutationUniteEdit', compact('mutation'));
    }

    public function update(Request $request, Mutation $mutation)
    {
        $request->validate([
            'num_message_mut' => 'required|string|max:255',
            'date_message_mut' => 'required|date',
            'num_message_disp' => 'nullable|string|max:255',
            'date_message_disp' => 'nullable|date',
            'fichier_pdf' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $data = $request->all();
        if ($request->hasFile('fichier_pdf')) {
            $data['fichier_pdf'] = $request->file('fichier_pdf')->store('mutations', 'public');
        }

        $mutation->update($data);
        return redirect()->back()->with('success', 'Mutation mise à jour.');
    }

    public function destroy(Mutation $mutation)
    {
        $mutation->delete();
        return redirect()->back()->with('success', 'Mutation supprimée.');
    }
}
