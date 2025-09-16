@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center text-uppercase">ÉDITER CONTACT D'URGENCE</h3>

    <form action="{{ route('contacts_urgence.update', $contact->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom_contact" class="form-label">Nom</label>
            <input type="text" name="nom_contact_urgence" class="form-control" id="nom_contact" value="{{ old('nom_contact_urgence', $contact->nom_contact_urgence) }}">
        </div>

        <div class="mb-3">
            <label for="prenom_contact" class="form-label">Prénom</label>
            <input type="text" name="prenom_contact_urgence" class="form-control" id="prenom_contact" value="{{ old('prenom_contact_urgence', $contact->prenom_contact_urgence) }}">
        </div>

        <div class="mb-3">
            <label for="genre" class="form-label">Genre</label>
            <input type="text" name="genre" class="form-control" id="genre" value="{{ old('genre', $contact->genre) }}">
        </div>

        <div class="mb-3">
            <label for="affiliation" class="form-label">Affiliation</label>
            <input type="text" name="affiliation" class="form-control" id="affiliation" value="{{ old('affiliation', $contact->affiliation) }}">
        </div>

        <div class="mb-3">
            <label for="contact" class="form-label">Contact</label>
            <input type="text" name="contact_urgence" class="form-control" id="contact" value="{{ old('contact_urgence', $contact->contact_urgence) }}">
        </div>

        <div class="mb-3">
            <label for="lieu" class="form-label">Lieu d'habitation</label>
            <input type="text" name="lieu_habitation" class="form-control" id="lieu" value="{{ old('lieu_habitation', $contact->lieu_habitation) }}">
        </div>

        <div class="text-end">
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
