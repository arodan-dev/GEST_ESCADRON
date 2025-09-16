@extends('layouts.app')

@section('content')
<div class="container">

    <h3 class="mb-4 text-center text-uppercase">Modifier les informations personnelles</h3>

    <form action="{{ route('personnels.updateInfosPerso', $personnel->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Champs classiques Infos Perso --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom', $personnel->nom) }}">
            </div>
            <div class="col-md-4">
                <label for="prenom" class="form-label">Prénom(s)</label>
                <input type="text" class="form-control" id="prenom" name="prenom" value="{{ old('prenom', $personnel->prenom) }}">
            </div>
            <div class="col-md-4">
                <label for="sexe" class="form-label">Sexe</label>
                <select class="form-control" id="sexe" name="sexe">
                    <option value="">--Choisir--</option>
                    <option value="M" {{ old('sexe', $personnel->sexe) == 'M' ? 'selected' : '' }}>Masculin</option>
                    <option value="F" {{ old('sexe', $personnel->sexe) == 'F' ? 'selected' : '' }}>Féminin</option>
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="date_naissance" class="form-label">Date de naissance</label>
                <input type="date" class="form-control" id="date_naissance" name="date_naissance" value="{{ old('date_naissance', optional($personnel->date_naissance)->format('Y-m-d')) }}">
            </div>
            <div class="col-md-4">
                <label for="lieu_naissance" class="form-label">Lieu de naissance</label>
                <input type="text" class="form-control" id="lieu_naissance" name="lieu_naissance" value="{{ old('lieu_naissance', $personnel->lieu_naissance) }}">
            </div>
            <div class="col-md-4">
                <label for="nationalite" class="form-label">Nationalité</label>
                <input type="text" class="form-control" id="nationalite" name="nationalite" value="{{ old('nationalite', $personnel->nationalite) }}">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="contact" class="form-label">Contact</label>
                <input type="text" class="form-control" id="contact" name="contact" value="{{ old('contact', $personnel->contact) }}">
            </div>
            <div class="col-md-4">
                <label for="groupe_sanguin" class="form-label">Groupe sanguin</label>
                <input type="text" class="form-control" id="groupe_sanguin" name="groupe_sanguin" value="{{ old('groupe_sanguin', $personnel->groupe_sanguin) }}">
            </div>
            <div class="col-md-4">
                <label for="taille" class="form-label">Taille</label>
                <input type="text" class="form-control" id="taille" name="taille" value="{{ old('taille', $personnel->taille) }}">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="poids" class="form-label">Poids</label>
                <input type="text" class="form-control" id="poids" name="poids" value="{{ old('poids', $personnel->poids) }}">
            </div>
            <div class="col-md-4">
                <label for="religion" class="form-label">Religion</label>
                <input type="text" class="form-control" id="religion" name="religion" value="{{ old('religion', $personnel->religion) }}">
            </div>
            <div class="col-md-4">
                <label for="num_cni" class="form-label">Numéro CNI</label>
                <input type="text" class="form-control" id="num_cni" name="num_cni" value="{{ old('num_cni', $personnel->num_cni) }}">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="num_permis_civil" class="form-label">Numéro permis civil</label>
                <input type="text" class="form-control" id="num_permis_civil" name="num_permis_civil" value="{{ old('num_permis_civil', $personnel->num_permis_civil) }}">
            </div>
            <div class="col-md-4">
                <label for="nom_pere" class="form-label">Nom du père</label>
                <input type="text" class="form-control" id="nom_pere" name="nom_pere" value="{{ old('nom_pere', $personnel->nom_pere) }}">
            </div>
            <div class="col-md-4">
                <label for="contact_pere" class="form-label">Contact du père</label>
                <input type="text" class="form-control" id="contact_pere" name="contact_pere" value="{{ old('contact_pere', $personnel->contact_pere) }}">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="nom_mere" class="form-label">Nom de la mère</label>
                <input type="text" class="form-control" id="nom_mere" name="nom_mere" value="{{ old('nom_mere', $personnel->nom_mere) }}">
            </div>
            <div class="col-md-4">
                <label for="contact_mere" class="form-label">Contact de la mère</label>
                <input type="text" class="form-control" id="contact_mere" name="contact_mere" value="{{ old('contact_mere', $personnel->contact_mere) }}">
            </div>
        </div>

        {{-- Accordéons --}}
        @php
        $accordeons = [
            ['title'=>'SITUATION MATRIMONIALE','list'=>$situationList,'type'=>'situation'],
            ['title'=>'ENFANTS','list'=>$enfantsList,'type'=>'enfants'],
            ['title'=>"PERSONNES À CONTACTER EN CAS D'URGENCE",'list'=>$contactsUrgenceList,'type'=>'contact'],
            ['title'=>'DIPLÔMES CIVILS','list'=>$diplomesList,'type'=>'diplome']
        ];
        @endphp

        @foreach($accordeons as $acc)
            <div x-data="{ open: false }" class="mb-2">
                <button @click="open = !open"
                        class="btn w-100 text-uppercase mb-1 fw-bold btn-outline-primary"
                        style="font-size:1.2rem;">
                    {{ $acc['title'] }}
                </button>
                <div x-show="open" x-cloak class="p-2 border rounded bg-light text-uppercase">

                    {{-- Situation matrimoniale --}}
                    @if($acc['type']=='situation')
                        @include('personnels.partials.situationMatrimonialeEdit', ['list'=>$acc['list']])
                    @elseif($acc['type']=='enfants')
                        @include('personnels.partials.enfantsEdit', ['list'=>$acc['list']])
                    @elseif($acc['type']=='contact')
                        @include('personnels.partials.contactUrgenceEdit', ['list'=>$acc['list']])
                    @elseif($acc['type']=='diplome')
                        @include('personnels.partials.diplomeCivilEdit', ['list'=>$acc['list']])
                    @endif

                </div>
            </div>
        @endforeach

        <div class="text-end mt-3">
            <button type="submit" class="btn btn-success">Enregistrer les modifications</button>
        </div>

    </form>
</div>
@endsection
