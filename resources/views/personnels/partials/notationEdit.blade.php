@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center text-uppercase">ÉDITER NOTATION ANNUELLE</h3>

    <form action="{{ route('notations.update', $notation->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="annee" class="form-label">Année</label>
            <input type="number" name="annee" class="form-control" id="annee" value="{{ old('annee', $notation->annee) }}">
        </div>

        <div class="mb-3">
            <label for="periode" class="form-label">Période</label>
            <input type="text" name="periode" class="form-control" id="periode" value="{{ old('periode', $notation->periode) }}">
        </div>

        <div class="mb-3">
            <label for="fonction" class="form-label">Fonction</label>
            <input type="text" name="fonction" class="form-control" id="fonction" value="{{ old('fonction', $notation->fonction) }}">
        </div>

        <div class="mb-3">
            <label for="niveau" class="form-label">Niveau</label>
            <input type="text" name="niveau" class="form-control" id="niveau" value="{{ old('niveau', $notation->niveau) }}">
        </div>

        <div class="mb-3">
            <label for="appreciation" class="form-label">Appréciation</label>
            <input type="text" name="appreciation" class="form-control" id="appreciation" value="{{ old('appreciation', $notation->appreciation) }}">
        </div>

        <div class="text-end">
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
