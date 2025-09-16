@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center text-uppercase">ÉDITER AVERTISSEMENT</h3>

    <form action="{{ route('avertissements.update', $avertissement->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="numero" class="form-label">Numéro avertissement</label>
            <input type="text" name="numero" class="form-control" id="numero" value="{{ old('numero', $avertissement->numero) }}">
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" name="date" class="form-control" id="date" value="{{ old('date', optional($avertissement->date)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label for="motif" class="form-label">Motif</label>
            <input type="text" name="motif" class="form-control" id="motif" value="{{ old('motif', $avertissement->motif) }}">
        </div>

        <div class="mb-3">
            <label for="libelle" class="form-label">Libellé</label>
            <input type="text" name="libelle" class="form-control" id="libelle" value="{{ old('libelle', $avertissement->libelle) }}">
        </div>

        <div class="text-end">
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
