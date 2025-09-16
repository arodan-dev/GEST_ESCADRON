@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4 text-center text-uppercase">ÉDITER MUTATION À L'UNITÉ</h3>

    <form action="{{ route('mutations.update', $mutation->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="num_message_mut" class="form-label">Numéro message de mutation</label>
            <input type="text" name="num_message_mut" class="form-control" id="num_message_mut" value="{{ old('num_message_mut', $mutation->num_message_mut) }}">
        </div>

        <div class="mb-3">
            <label for="date_message_mut" class="form-label">Date message de mutation</label>
            <input type="date" name="date_message_mut" class="form-control" id="date_message_mut" value="{{ old('date_message_mut', optional($mutation->date_message_mut)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label for="num_message_disp" class="form-label">Numéro message de disponibilité</label>
            <input type="text" name="num_message_disp" class="form-control" id="num_message_disp" value="{{ old('num_message_disp', $mutation->num_message_disp) }}">
        </div>

        <div class="mb-3">
            <label for="date_message_disp" class="form-label">Date message de disponibilité</label>
            <input type="date" name="date_message_disp" class="form-control" id="date_message_disp" value="{{ old('date_message_disp', optional($mutation->date_message_disp)->format('Y-m-d')) }}">
        </div>

        <div class="mb-3">
            <label for="fichier_pdf" class="form-label">Fichier PDF</label>
            <input type="file" name="fichier_pdf" class="form-control" id="fichier_pdf">
            @if($mutation->fichier_pdf)
                <a href="{{ asset('storage/'.$mutation->fichier_pdf) }}" target="_blank" class="d-block mt-1">Voir PDF actuel</a>
            @endif
        </div>

        <div class="text-end">
            <a href="{{ url()->previous() }}" class="btn btn-secondary me-2">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
