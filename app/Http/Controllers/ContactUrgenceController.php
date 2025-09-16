<?php

namespace App\Http\Controllers;

use App\Models\ContactUrgence;
use Illuminate\Http\Request;

class ContactUrgenceController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'lien' => 'nullable|string|max:255',
            'contact' => 'required|string|max:50',
        ]);

        ContactUrgence::create($data);
        return back()->with('success', 'Contact d\'urgence ajouté.');
    }

    public function edit(ContactUrgence $contactUrgence)
    {
        return view('personnels.partials.contactUrgenceEdit', compact('contactUrgence'));
    }

    public function update(Request $request, ContactUrgence $contactUrgence)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'nullable|string|max:255',
            'lien' => 'nullable|string|max:255',
            'contact' => 'required|string|max:50',
        ]);

        $contactUrgence->update($data);
        return back()->with('success', 'Contact d\'urgence mis à jour.');
    }

    public function destroy(ContactUrgence $contactUrgence)
    {
        $contactUrgence->delete();
        return back()->with('success', 'Contact d\'urgence supprimé.');
    }
}
