@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center text-uppercase">ÉDITER STAGE / FORMATION</h3>

    <form action="{{ route('stages_formations.update', $stage->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="libelle_stage" class="form-label">Stage / Formation</label>
            <input type="text" name="libelle_stage" class="form-control" id="libelle_stage" value="{{ old('libelle_stage', $stage->libelle_stage_formation ?? $stage->libelle) }}">
        </div>

        <div class="mb-3">
            <label for="lieu_stage" class="form-label">Lieu</label>
            <input type="text" name="lieu_stage" class="form-control" id="lieu_stage" value="{{ old('lieu_stage', $stage->lieu_stage_formation ?? $stage->lieu) }}">
        </div>

        <div class="mb-3">
            <label for="date_debut" class="form-label">Date début</label>
            <input type="date" name="date_debut" class="form-control" id="date_debut" value="{{ old('date_debut', optional($stage->date_debut)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label for="date_fin" class="form-label">Date fin</label>
            <input type="date" name="date_fin" class="form-control" id="date_fin" value="{{ old('date_fin', optional($stage->date_fin)->format('Y-m-d')) }}">
        </div>

        <div class="text-end">
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
