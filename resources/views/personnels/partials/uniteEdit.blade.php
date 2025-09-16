@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center text-uppercase">ÉDITER UNITÉ</h3>

    <form action="{{ route('unites.update', $unite->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="libelle_unite" class="form-label">Unité</label>
            <input type="text" name="libelle_unite" class="form-control" id="libelle_unite" value="{{ old('libelle_unite', $unite->libelle_unite) }}">
        </div>

        <div class="mb-3">
            <label for="fonction" class="form-label">Fonction</label>
            <input type="text" name="fonction" class="form-control" id="fonction" value="{{ old('fonction', $unite->fonction) }}">
        </div>

        <div class="mb-3">
            <label for="date_debut" class="form-label">Date début</label>
            <input type="date" name="date_debut" class="form-control" id="date_debut" value="{{ old('date_debut', optional($unite->date_debut)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label for="date_fin" class="form-label">Date fin</label>
            <input type="date" name="date_fin" class="form-control" id="date_fin" value="{{ old('date_fin', optional($unite->date_fin)->format('Y-m-d')) }}">
        </div>

        <div class="text-end">
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
