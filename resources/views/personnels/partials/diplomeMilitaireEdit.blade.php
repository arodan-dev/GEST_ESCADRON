@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center text-uppercase">ÉDITER DIPLÔME MILITAIRE</h3>

    <form action="{{ route('diplomes_militaires.update', $personnel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="matricule" class="form-label">Matricule</label>
            <input type="text" name="matricule" class="form-control" id="matricule" value="{{ old('matricule', $personnel->matricule) }}">
        </div>

        <div class="mb-3">
            <label for="libelle" class="form-label">Diplôme</label>
            <input type="text" name="libelle" class="form-control" id="libelle" value="{{ old('libelle', $personnel->libelle) }}">
        </div>

        <div class="mb-3">
            <label for="structure_formation" class="form-label">Structure de formation</label>
            <input type="text" name="structure_formation" class="form-control" id="structure_formation" value="{{ old('structure_formation', $personnel->structure_formation) }}">
        </div>

        <div class="mb-3">
            <label for="date_obtention" class="form-label">Date d'obtention</label>
            <input type="date" name="date_obtention" class="form-control" id="date_obtention" value="{{ old('date_obtention', optional($personnel->date_obtention)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label for="observation" class="form-label">Observation</label>
            <input type="text" name="observation" class="form-control" id="observation" value="{{ old('observation', $personnel->observation) }}">
        </div>

        <div class="mb-3">
            <label for="fichier_pdf" class="form-label">Fichier PDF</label>
            <input type="file" name="fichier_pdf" class="form-control" id="fichier_pdf">
            @if($personnel->fichier_pdf)
                <a href="{{ asset('storage/'.$personnel->fichier_pdf) }}" target="_blank" class="d-block mt-1">Voir PDF actuel</a>
            @endif
        </div>

        <div class="text-end">
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
