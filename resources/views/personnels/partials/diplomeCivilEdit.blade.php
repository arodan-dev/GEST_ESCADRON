@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center text-uppercase">ÉDITER DIPLÔME CIVIL</h3>

    <form action="{{ route('diplomes_civils.update', $diplome->id) }}" method="POST" enctype="multipart/form-data">
               @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="matricule" class="form-label">Matricule</label>
            <input type="text" name="matricule" class="form-control" id="matricule" value="{{ old('matricule', $diplome->matricule) }}">
        </div>

        <div class="mb-3">
            <label for="diplome" class="form-label">Diplôme</label>
            <input type="text" name="diplome" class="form-control" id="diplome" value="{{ old('diplome', $diplome->diplome) }}">
        </div>

        <div class="mb-3">
            <label for="option" class="form-label">Option</label>
            <input type="text" name="option" class="form-control" id="option" value="{{ old('option', $diplome->option) }}">
        </div>

        <div class="mb-3">
            <label for="date_obtention" class="form-label">Date obtention</label>
            <input type="date" name="date_obtention" class="form-control" id="date_obtention" value="{{ old('date_obtention', optional($diplome->date_obtention)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label for="observation" class="form-label">Observation</label>
            <input type="text" name="observation" class="form-control" id="observation" value="{{ old('observation', $diplome->observation) }}">
        </div>

        <div class="mb-3">
            <label for="fichier_pdf" class="form-label">Fichier PDF</label>
            <input type="file" name="fichier_pdf" class="form-control" id="fichier_pdf">
            @if($diplome->fichier_pdf)
                <a href="{{ asset('storage/'.$diplome->fichier_pdf) }}" target="_blank" class="d-block mt-1">Voir PDF actuel</a>
            @endif
        </div>

        <div class="text-end">
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
