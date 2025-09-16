@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center text-uppercase">ÉDITER ENFANT</h3>

    <form action="{{ route('enfants.update', $enfant->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" id="nom" value="{{ old('nom', $enfant->nom) }}">
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" class="form-control" id="prenom" value="{{ old('prenom', $enfant->prenom) }}">
        </div>

        <div class="mb-3">
            <label for="date_naissance" class="form-label">Date de naissance</label>
            <input type="date" name="date_naissance" class="form-control" id="date_naissance" value="{{ old('date_naissance', optional($enfant->date_naissance)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label for="lieu_naissance" class="form-label">Lieu de naissance</label>
            <input type="text" name="lieu_naissance" class="form-control" id="lieu_naissance" value="{{ old('lieu_naissance', $enfant->lieu_naissance) }}">
        </div>

        <div class="mb-3">
            <label for="num_extrait" class="form-label">Numéro extrait</label>
            <input type="text" name="num_extrait" class="form-control" id="num_extrait" value="{{ old('num_extrait', $enfant->num_extrait) }}">
        </div>

        <div class="mb-3">
            <label for="fichier_pdf_extrait" class="form-label">Fichier PDF extrait</label>
            <input type="file" name="fichier_pdf_extrait" class="form-control" id="fichier_pdf_extrait">
            @if($enfant->fichier_pdf_extrait)
                <a href="{{ asset('storage/'.$enfant->fichier_pdf_extrait) }}" target="_blank" class="d-block mt-1">Voir PDF actuel</a>
            @endif
        </div>

        <div class="text-end">
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
