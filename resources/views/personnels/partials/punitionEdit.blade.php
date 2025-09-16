@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center text-uppercase">ÉDITER PUNITION</h3>

    <form action="{{ route('punitions.update', $punition->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="num_punition" class="form-label">Numéro punition</label>
            <input type="text" name="num_punition" class="form-control" id="num_punition" value="{{ old('num_punition', $punition->num_punition) }}">
        </div>

        <div class="mb-3">
            <label for="date_punition" class="form-label">Date punition</label>
            <input type="date" name="date_punition" class="form-control" id="date_punition" value="{{ old('date_punition', optional($punition->date_punition)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label for="jours_arret" class="form-label">Jour d'arrêt de rigueur</label>
            <input type="number" name="jours_arret" class="form-control" id="jours_arret" value="{{ old('jours_arret', $punition->jours_arret) }}">
        </div>

        <div class="mb-3">
            <label for="motif" class="form-label">Motif</label>
            <input type="text" name="motif" class="form-control" id="motif" value="{{ old('motif', $punition->motif) }}">
        </div>

        <div class="mb-3">
            <label for="libelle" class="form-label">Libellé</label>
            <input type="text" name="libelle" class="form-control" id="libelle" value="{{ old('libelle', $punition->libelle) }}">
        </div>

        <div class="text-end">
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
