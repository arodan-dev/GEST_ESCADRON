@extends('layouts.app')

@section('title', "Ajouter un personnel")

@section('content')

    <div class="container mt-4">
        <h2 class="mb-4 fw-bold text-uppercase">Ajouter un gendarme</h2>

        <form action="{{ route('personnels.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                {{-- NOM --}}
                <div class="col-md-6">
                    <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" id="nom" class="form-control"
                           value="{{ old('nom') }}" required>
                </div>

                {{-- PRENOM --}}
                <div class="col-md-6">
                    <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom" id="prenom" class="form-control"
                           value="{{ old('prenom') }}" required>
                </div>

                {{-- GRADE --}}
                <div class="col-md-6">
                    <label for="grade_id" class="form-label">Grade <span class="text-danger">*</span></label>
                    <select name="grade_id" id="grade_id" class="form-select" required>
                        <option value="">-- Sélectionnez --</option>
                        @foreach($grades as $grade)
                            <option value="{{ $grade->id }}" {{ old('grade_id') == $grade->id ? 'selected' : '' }}>
                                {{ $grade->code }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- MATRICULE --}}
                <div class="col-md-6">
                    <label for="matricule" class="form-label">Matricule</label>
                    <input type="text" name="matricule" id="matricule" class="form-control"
                           value="{{ old('matricule') }}">
                    <small class="text-muted">
                        ⚠️ Si vous sélectionnez un grade d’<strong>officier</strong> et laissez vide, le matricule sera automatiquement enregistré comme <strong>SM</strong>.
                    </small>
                </div>

                {{-- FONCTION --}}
                <div class="col-md-6">
                    <label for="fonction_id" class="form-label">Fonction</label>
                    <select name="fonction_id" id="fonction_id" class="form-select">
                        <option value="">-- Sélectionnez --</option>
                        @foreach($fonctions as $fonction)
                            <option value="{{ $fonction->id }}" {{ old('fonction_id') == $fonction->id ? 'selected' : '' }}>
                                {{ $fonction->libelle }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- PELOTON --}}
                <div class="col-md-6">
                    <label for="peloton_id" class="form-label">Peloton</label>
                    <select name="peloton_id" id="peloton_id" class="form-select">
                        <option value="">-- Sélectionnez --</option>
                        @foreach($pelotons as $peloton)
                            <option value="{{ $peloton->id }}" {{ old('peloton_id') == $peloton->id ? 'selected' : '' }}>
                                {{ $peloton->libelle }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- CONTACT --}}
                <div class="col-md-6">
                    <label for="contact" class="form-label">Contact</label>
                    <input type="text" name="contact" id="contact" class="form-control"
                           value="{{ old('contact') }}">
                </div>
            </div>

            {{-- BOUTONS --}}
            <div class="mt-4">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Enregistrer
                </button>
                <a href="{{ route('personnels.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
            </div>
        </form>
    </div>

@endsection
