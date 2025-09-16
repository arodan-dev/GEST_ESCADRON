@extends('layouts.app')

@section('title', "Modifier un gendarme")

@section('content')
<div class="container">
    <h1 class="mb-4 text-center">
        📝 Modification des informations du
        {{ $personnel->grade->libelle ?? '-' }}
        {{ $personnel->nom }} {{ $personnel->prenom }}
        ({{ $personnel->matricule }})
    </h1>


    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('personnels.update', $personnel->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    {{-- Grade --}}
                    <div class="col-md-4">
                        <label for="grade_id" class="form-label fw-bold">Grade</label>
                        <select name="grade_id" id="grade_id" class="form-select" required>
                            <option value="">-- Sélectionner --</option>
                            @foreach ($grades as $grade)
                                <option value="{{ $grade->id }}"
                                    {{ $personnel->grade_id == $grade->id ? 'selected' : '' }}>
                                    {{ $grade->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Nom --}}
                    <div class="col-md-4">
                        <label for="nom" class="form-label fw-bold">Nom</label>
                        <input type="text" name="nom" id="nom"
                               value="{{ old('nom', $personnel->nom) }}"
                               class="form-control" required>
                    </div>

                    {{-- Prénom --}}
                    <div class="col-md-4">
                        <label for="prenom" class="form-label fw-bold">Prénom</label>
                        <input type="text" name="prenom" id="prenom"
                               value="{{ old('prenom', $personnel->prenom) }}"
                               class="form-control" required>
                    </div>

                    {{-- Matricule --}}
                    <div class="col-md-4">
                        <label for="matricule" class="form-label fw-bold">Matricule</label>
                        <input type="text" name="matricule" id="matricule"
                               value="{{ old('matricule', $personnel->matricule) }}"
                               class="form-control">
                    </div>

                    {{-- Fonction --}}
                    <div class="col-md-4">
                        <label for="fonction_id" class="form-label fw-bold">Fonction</label>
                        <select name="fonction_id" id="fonction_id" class="form-select" required>
                            <option value="">-- Sélectionner --</option>
                            @foreach ($fonctions as $fonction)
                                <option value="{{ $fonction->id }}"
                                    {{ $personnel->fonction_id == $fonction->id ? 'selected' : '' }}>
                                    {{ $fonction->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Peloton --}}
                    <div class="col-md-4">
                        <label for="peloton_id" class="form-label fw-bold">Peloton</label>
                        <select name="peloton_id" id="peloton_id" class="form-select" required>
                            <option value="">-- Sélectionner --</option>
                            @foreach ($pelotons as $peloton)
                                <option value="{{ $peloton->id }}"
                                    {{ $personnel->peloton_id == $peloton->id ? 'selected' : '' }}>
                                    {{ $peloton->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Contact --}}
                    <div class="col-md-6">
                        <label for="contact" class="form-label fw-bold">Contact</label>
                        <input type="text" name="contact" id="contact"
                               value="{{ old('contact', $personnel->contact) }}"
                               class="form-control">
                    </div>
                </div>

                {{-- BOUTONS --}}
                <div class="mt-4 d-flex justify-content-between">
                    <a href="{{ route('personnels.index') }}" class="btn btn-secondary">
                        ⬅ Retour
                    </a>
                    <button type="submit" class="btn btn-primary">
                        💾 Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
