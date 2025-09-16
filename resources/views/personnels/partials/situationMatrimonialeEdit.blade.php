@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center text-uppercase">ÉDITER SITUATION MATRIMONIALE</h3>

    <form action="{{ route('situation_matrimoniale.update', $situation->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="etat" class="form-label">État</label>
            <input type="text" name="etat" class="form-control" id="etat" value="{{ old('etat', $situation->etat) }}">
        </div>

        <div class="mb-3">
            <label for="nom_conjoint" class="form-label">Nom du conjoint</label>
            <input type="text" name="nom_conjoint" class="form-control" id="nom_conjoint" value="{{ old('nom_conjoint', $situation->nom_conjoint) }}">
        </div>

        <div class="mb-3">
            <label for="prenom_conjoint" class="form-label">Prénom du conjoint</label>
            <input type="text" name="prenom_conjoint" class="form-control" id="prenom_conjoint" value="{{ old('prenom_conjoint', $situation->prenom_conjoint) }}">
        </div>

        <div class="mb-3">
            <label for="contact_conjoint" class="form-label">Contacts conjoint</label>
            <input type="text" name="contact_conjoint" class="form-control" id="contact_conjoint" value="{{ old('contact_conjoint', $situation->contact_conjoint) }}">
        </div>

        <div class="mb-3">
            <label for="date_mariage" class="form-label">Date mariage</label>
            <input type="date" name="date_mariage" class="form-control" id="date_mariage" value="{{ old('date_mariage', optional($situation->date_mariage)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label for="lieu_mariage" class="form-label">Lieu mariage</label>
            <input type="text" name="lieu_mariage" class="form-control" id="lieu_mariage" value="{{ old('lieu_mariage', $situation->lieu_mariage) }}">
        </div>

        <div class="mb-3">
            <label for="numero_acte_mariage" class="form-label">Numéro acte</label>
            <input type="text" name="numero_acte_mariage" class="form-control" id="numero_acte_mariage" value="{{ old('numero_acte_mariage', $situation->numero_acte_mariage) }}">
        </div>

        <div class="mb-3">
            <label for="fichier_pdf_acte" class="form-label">Fichier PDF acte</label>
            <input type="file" name="fichier_pdf_acte" class="form-control" id="fichier_pdf_acte">
            @if($situation->fichier_pdf_acte)
                <a href="{{ asset('storage/'.$situation->fichier_pdf_acte) }}" target="_blank" class="d-block mt-1">Voir PDF actuel</a>
            @endif
        </div>

        <div class="text-end">
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
