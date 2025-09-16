@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center text-uppercase">ÉDITER RÉCOMPENSE / DÉCORATION</h3>

    <form action="{{ route('recompenses_decoration.update', $recompense->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="libelle" class="form-label">Libellé</label>
            <input type="text" name="libelle" class="form-control" id="libelle" value="{{ old('libelle', $recompense->libelle) }}">
        </div>

        <div class="mb-3">
            <label for="motif" class="form-label">Motif</label>
            <input type="text" name="motif" class="form-control" id="motif" value="{{ old('motif', $recompense->motif) }}">
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <input type="text" name="type" class="form-control" id="type" value="{{ old('type', $recompense->type) }}">
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" name="date" class="form-control" id="date" value="{{ old('date', optional($recompense->date)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label for="fichier_pdf" class="form-label">Fichier PDF</label>
            <input type="file" name="fichier_pdf" class="form-control" id="fichier_pdf">
            @if($recompense->fichier_pdf)
                <a href="{{ asset('storage/'.$recompense->fichier_pdf) }}" target="_blank" class="d-block mt-1">Voir PDF actuel</a>
            @endif
        </div>

        <div class="text-end">
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
