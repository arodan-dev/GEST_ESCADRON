@extends('layouts.app')

@section('page_title', 'ETAT SIGNALETIQUE DU GENDARME')

@section('content')

<hr style="border-top: 5px solid #000; width: 90%; margin: 0 auto 1rem auto;">

<div class="container-fluid py-4 text-uppercase">

    {{-- Préparer robustement les collections / fallbacks de relations --}}
    @php
        $situationList            = $personnel->situationMatrimoniale ?? $personnel->situation_matrimoniale ?? $personnel->situations_matrimoniales ?? [];
        $mutationsList            = $personnel->mutation ?? $personnel->mutations ?? [];
        $enfantsList              = $personnel->enfants ?? [];
        $contactsUrgenceList      = $personnel->contactsUrgence ?? [];
        $unitesList               = $personnel->unites ?? $personnel->unite ?? [];
        $stagesList               = $personnel->stagesFormations ?? $personnel->stage_formation ?? $personnel->stages_formations ?? [];
        $recompList               = $personnel->recompensesDecorations ?? $personnel->recompense_decoration ?? $personnel->recompenses_decorations ?? [];
        $punitionsList            = $personnel->punitions ?? $personnel->punition ?? [];
        $diplomesList             = $personnel->diplomes ?? [];            // diplômes civils (utilisé plus bas)
        $diplomesMilitairesList   = $personnel->diplomesMilitaires ?? $personnel->diplomes_militaires ?? [];
        $notationsList            = $personnel->notations ?? $personnel->notation ?? [];
        $avertList                = $personnel->avertissements ?? $personnel->avertissement ?? [];
        $lastMutation             = collect($mutationsList)->first();
    @endphp

    {{-- TITRE --}}

    <h3 class="mb-3 text-center fs-2">
        {{ strtoupper($personnel->grade->libelle ?? '—') }}
    </h3>
    <h3 class="mb-3 text-center fw-bold fs-1" style="color:red">
         {{ strtoupper($personnel->nom ?? '—') }}
         {{ strtoupper($personnel->prenom ?? '') }}
    </h3>

    {{-- Photo centrée rectangulaire avec ombre --}}
    <div style="display: flex; justify-content: center; margin-bottom: 1rem;">
        <img src="{{ asset('storage/'.$personnel->photo ?? 'default-photo.jpg') }}"
             alt="Photo du gendarme"
             style="width: 250px; height: 300px; object-fit: cover; border: 3px solid #000; box-shadow: 0 4px 8px rgba(0,0,0,0.3);">
    </div>

<br><br>
    {{-- INFORMATIONS PROFESSIONNELLES --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-header bg-success text-white fw-bold fs-2 text-center"><strong>INFORMATIONS PROFESSIONNELLES</strong></div>
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-sm text-uppercase mb-2">
                    <tbody>
                        <tr><th>STATUT</th><td>{{ strtoupper($personnel->statut ?? '—') }}</td></tr>
                        <tr><th>GRADE</th><td>{{ strtoupper($personnel->grade?->code ?? $personnel->grade?->libelle ?? '—') }}</td></tr>
                        <tr><th>MATRICULE</th><td>{{ strtoupper($personnel->matricule ?? '—') }}</td></tr>
                        <tr><th>FONCTION</th><td>{{ strtoupper($personnel->fonction?->abr ?? $personnel->fonction?->libelle ?? '—') }}</td></tr>
                        <tr><th>PELOTON</th><td>{{ strtoupper($personnel->peloton?->abr ?? $personnel->peloton?->libelle ?? '—') }}</td></tr>
                        <tr><th>ECOLE DE FORMATION</th><td>{{ strtoupper($personnel->ecole_formation ?? '—') }}</td></tr>
                        <tr><th>DATE DÉBUT CARRIÈRE</th><td>{{ $personnel->date_incorporation?->format('d/m/Y') ?? '—' }}</td></tr>
                        <tr><th>DATE FIN CARRIÈRE</th><td>{{ $personnel->date_retraite?->format('d/m/Y') ?? '—' }}</td></tr>
                        <tr><th>SPÉCIALITÉS</th><td>{{ strtoupper($personnel->specialites ?? '—') }}</td></tr>
                        <tr><th>NUMERO PERMIS MILITAIRE</th><td>{{ strtoupper($personnel->permis_militaire ?? '—') }}</td></tr>
                    </tbody>
                </table>
            </div>

            {{-- Diplômes militaires (Alpine.js) --}}
            <div x-data="{ open: false }" class="mb-2">
                <button @click="open = !open"
                        class="btn btn-outline-success w-100 text-uppercase mb-1"
                        style="font-size:1.2rem;">
                    DIPLÔMES MILITAIRES
                </button>

                <div x-show="open" x-transition x-cloak class="p-2 border rounded bg-light text-uppercase">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm text-uppercase mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>DIPLÔME</th>
                                    <th>MATRICULE</th>
                                    <th>STRUCTURE FORMATION</th>
                                    <th>DATE OBTENTION</th>
                                    <th>OBSERVATION</th>
                                    <th>MESSAGE</th>
                                    <th>FICHIER PDF</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($diplomesMilitairesList as $dm)
                                    <tr>
                                        <td>{{ strtoupper($dm->libelle ?? '—') }}</td>
                                        <td>{{ strtoupper($dm->matricule ?? $personnel->matricule ?? '—') }}</td>
                                        <td>{{ strtoupper($dm->structure_formation ?? '—') }}</td>
                                        <td>{{ $dm->date_obtention?->format('d/m/Y') ?? '—' }}</td>
                                        <td>{{ strtoupper($dm->observation ?? '—') }}</td>
                                        <td>{{ strtoupper($dm->message_diplome_militaire ?? '—') }}</td>
                                        <td>
                                            @if(!empty($dm->fichier_pdf))
                                                <a href="{{ asset('storage/'.$dm->fichier_pdf) }}" target="_blank">Voir PDF</a>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('diplomeMilitaire.edit', $dm->id) }}" class="text-primary me-2">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('diplomeMilitaire.destroy', $dm->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0 m-0 text-danger"
                                                        onclick="return confirm('Confirmer la suppression ?')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">— Aucun diplôme militaire enregistré —</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Mutations (Alpine) --}}
            <div x-data="{ open: false }" class="mt-2">
                <button @click="open = !open"
                        class="btn btn-outline-success w-100 text-uppercase mb-1"
                        style="font-size:1.2rem;">
                    MUTATION A L'UNITE
                </button>

                <div x-show="open" x-transition x-cloak class="p-2 border rounded bg-light text-uppercase">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm text-uppercase mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>NUMÉRO MESSAGE DE MUTATION</th>
                                    <th>DATE MESSAGE DE MUTATION</th>
                                    <th>NUMÉRO MESSAGE DE DISPONIBILITÉ</th>
                                    <th>DATE MESSAGE DE DISPONIBILITÉ</th>
                                    <th>PDF</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mutationsList ?? [] as $mutation)
                                    <tr>
                                        <td>{{ strtoupper($mutation->num_message_mut ?? '—') }}</td>
                                        <td>{{ $mutation->date_message_mut?->format('d/m/Y') ?? '—' }}</td>
                                        <td>{{ strtoupper($mutation->num_message_disp ?? '—') }}</td>
                                        <td>{{ $mutation->date_message_disp?->format('d/m/Y') ?? '—' }}</td>
                                        <td>
                                            @if(!empty($mutation->fichier_pdf))
                                                <a href="{{ asset('storage/'.$mutation->fichier_pdf) }}" target="_blank">Voir PDF</a>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {{-- Boutons Modifier / Supprimer --}}
                                            <a href="{{ route('mutations.edit', $mutation->id) }}" class="text-primary me-2">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('mutations.destroy', $mutation->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link p-0 m-0 text-danger" onclick="return confirm('Confirmer la suppression ?')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">— Aucune mutation enregistrée —</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
        {{-- Section Infos Pro --}}
        <div class="card mb-3">
            <div class="card-header text-uppercase fw-bold">Infos Pro</div>
            <div class="card-body">
                {{-- Champs classiques + accordéons Diplômes Militaires / Mutation --}}
                @include('personnels.partials.diplomeMilitaireEdit')
                @include('personnels.partials.edit.mutationUnite')

                {{-- Bouton ÉDITER Infos Pro
                <a href="{{ route('personnels.editInfosPro', $personnel->id) }}" class="btn btn-primary mt-2 w-100">
                    ÉDITER INFOS PRO
                </a>--}}
            </div>
        </div>

    </div>
    <br><br><br><br>
    {{-- INFORMATIONS PERSONNELLES --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-header bg-primary text-white fw-bold fs-2 text-center"><strong>INFORMATIONS PERSONNELLES</strong></div>
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-sm text-uppercase mb-2">
                    <tbody>
                        <tr><th>NOM</th><td>{{ strtoupper($personnel->nom ?? '—') }}</td></tr>
                        <tr><th>PRÉNOM(S)</th><td>{{ strtoupper($personnel->prenom ?? $personnel->prenoms ?? '—') }}</td></tr>
                        <tr><th>SEXE</th><td>{{ strtoupper($personnel->sexe ?? '—') }}</td></tr>
                        <tr><th>DATE DE NAISSANCE</th><td>{{ $personnel->date_naissance?->format('d/m/Y') ?? '—' }}</td></tr>
                        <tr><th>LIEU DE NAISSANCE</th><td>{{ strtoupper($personnel->lieu_naissance ?? '—') }}</td></tr>
                        <tr><th>NATIONALITÉ</th><td>{{ strtoupper($personnel->nationalite ?? '—') }}</td></tr>
                        <tr><th>CONTACT</th><td>{{ strtoupper($personnel->contact ?? '—') }}</td></tr>
                        <tr><th>GROUPE SANGUIN</th><td>{{ strtoupper($personnel->groupe_sanguin ?? '—') }}</td></tr>
                        <tr><th>TAILLE</th><td>{{ $personnel->taille ? $personnel->taille . ' CM' : '—' }}</td></tr>
                        <tr><th>POIDS</th><td>{{ $personnel->poids ? $personnel->poids . ' KG' : '—' }}</td></tr>
                        <tr><th>RELIGION</th><td>{{ strtoupper($personnel->religion ?? '—') }}</td></tr>
                        <tr><th>NUMÉRO CNI</th><td>{{ strtoupper($personnel->cni ?? '—') }}</td></tr>
                        <tr><th>NUMÉRO PERMIS CIVIL</th><td>{{ strtoupper($personnel->permis_civil ?? '—') }}</td></tr>
                        <tr><th>NOM DU PERE</th><td>{{ strtoupper($personnel->nom_pere ?? '—') }}</td></tr>
                        <tr><th>CONTACT DU PERE</th><td>{{ strtoupper($personnel->contact_pere ?? '—') }}</td></tr>
                        <tr><th>NOM DE LA MERE</th><td>{{ strtoupper($personnel->nom_mere ?? '—') }}</td></tr>
                        <tr><th>CONTACT DE LA MERE</th><td>{{ strtoupper($personnel->contact_mere ?? '—') }}</td></tr>
                    </tbody>
                </table>
            </div>

            {{-- Accordéons Infos Perso --}}
            @php
                $accordeons = [
                    ['title'=>'SITUATION MATRIMONIALE','list'=>$situationList,'type'=>'situation'],
                    ['title'=>'ENFANTS','list'=>$enfantsList,'type'=>'enfants'],
                    ['title'=>'PERSONNES À CONTACTER EN CAS D\'URGENCE','list'=>$contactsUrgenceList,'type'=>'contact'],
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
                    <div x-show="open" x-transition x-cloak class="p-2 border rounded bg-light text-uppercase">

                        {{-- Situation matrimoniale --}}
                        @if($acc['type']=='situation')
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm mb-0 text-uppercase">
                                    <thead>
                                        <tr>
                                            <th>ÉTAT</th>
                                            <th>NOM CONJOINT</th>
                                            <th>PRÉNOM CONJOINT</th>
                                            <th>CONTACTS CONJOINT</th>
                                            <th>DATE MARIAGE</th>
                                            <th>LIEU MARIAGE</th>
                                            <th>N° ACTE</th>
                                            <th>FICHIER ACTE</th>
                                            <th>ACTIONS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($acc['list'] as $s)
                                            <tr>
                                                <td>{{ strtoupper($s->etat ?? '—') }}</td>
                                                <td>{{ strtoupper($s->nom_conjoint ?? '—') }}</td>
                                                <td>{{ strtoupper($s->prenom_conjoint ?? '—') }}</td>
                                                <td>{{ strtoupper($s->contact_conjoint ?? '—') }}</td>
                                                <td>{{ $s->date_mariage?->format('d/m/Y') ?? '—' }}</td>
                                                <td>{{ strtoupper($s->lieu_mariage ?? '—') }}</td>
                                                <td>{{ strtoupper($s->numero_acte_mariage ?? '—') }}</td>
                                                <td>
                                                    @if(!empty($s->fichier_pdf_acte))
                                                        <a href="{{ asset('storage/'.$s->fichier_pdf_acte) }}" target="_blank">Voir PDF</a>
                                                    @else — @endif
                                                </td>
                                                <td>
                                                    <a href="#" class="text-primary me-2"><i class="bi bi-pencil-fill"></i></a>
                                                    <a href="#" class="text-danger"><i class="bi bi-trash-fill"></i></a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="9" class="text-center">Aucune donnée</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        {{-- Enfants --}}
                        @elseif($acc['type']=='enfants')
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm mb-0 text-uppercase">
                                    <thead>
                                        <tr>
                                            <th>NOM</th>
                                            <th>PRÉNOM</th>
                                            <th>DATE DE NAISSANCE</th>
                                            <th>LIEU DE NAISSANCE</th>
                                            <th>N° EXTRAIT</th>
                                            <th>FICHIER EXTRAIT</th>
                                            <th>ACTIONS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($acc['list'] as $enf)
                                            <tr>
                                                <td>{{ strtoupper($enf->nom ?? '—') }}</td>
                                                <td>{{ strtoupper($enf->prenom ?? '—') }}</td>
                                                <td>{{ $enf->date_naissance?->format('d/m/Y') ?? '—' }}</td>
                                                <td>{{ strtoupper($enf->lieu_naissance ?? '—') }}</td>
                                                <td>{{ strtoupper($enf->num_extrait ?? '—') }}</td>
                                                <td>
                                                    @if(!empty($enf->fichier_pdf_extrait))
                                                        <a href="{{ asset('storage/'.$enf->fichier_pdf_extrait) }}" target="_blank">Voir PDF</a>
                                                    @else — @endif
                                                </td>
                                                <td>
                                                    <a href="#" class="text-primary me-2"><i class="bi bi-pencil-fill"></i></a>
                                                    <a href="#" class="text-danger"><i class="bi bi-trash-fill"></i></a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="7" class="text-center">Aucun enfant</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        {{-- Contact urgence --}}
                        @elseif($acc['type']=='contact')
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm mb-0 text-uppercase">
                                    <thead>
                                        <tr>
                                            <th>NOM</th>
                                            <th>PRÉNOM</th>
                                            <th>GENRE</th>
                                            <th>AFFILIATION</th>
                                            <th>CONTACT</th>
                                            <th>LIEU HABITATION</th>
                                            <th>ACTIONS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($acc['list'] as $c)
                                            <tr>
                                                <td>{{ strtoupper($c->nom_contact_urgence ?? '—') }}</td>
                                                <td>{{ strtoupper($c->prenom_contact_urgence ?? '—') }}</td>
                                                <td>{{ strtoupper($c->genre ?? '—') }}</td>
                                                <td>{{ strtoupper($c->affiliation ?? '—') }}</td>
                                                <td>{{ strtoupper($c->contact_urgence ?? '—') }}</td>
                                                <td>{{ strtoupper($c->lieu_habitation ?? '—') }}</td>
                                                <td>
                                                    <a href="#" class="text-primary me-2"><i class="bi bi-pencil-fill"></i></a>
                                                    <a href="#" class="text-danger"><i class="bi bi-trash-fill"></i></a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="7" class="text-center">Aucun contact urgence</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                        {{-- Diplômes civils --}}
                        @elseif($acc['type'] == 'diplome')
                            <div class="table-responsive mt-2">
                                <table class="table table-bordered table-sm text-uppercase mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>MATRICULE</th>
                                            <th>DIPLÔME</th>
                                            <th>OPTION</th>
                                            <th>DATE OBTENTION</th>
                                            <th>OBSERVATION</th>
                                            <th>FICHIER PDF</th>
                                            <th>ACTIONS</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($acc['list'] as $d)
                                            <tr>
                                                <td>{{ strtoupper($d->matricule ?? $personnel->matricule ?? '—') }}</td>
                                                <td>{{ strtoupper($d->diplome ?? '—') }}</td>
                                                <td>{{ strtoupper($d->option ?? '—') }}</td>
                                                <td>{{ $d->date_obtention?->format('d/m/Y') ?? '—' }}</td>
                                                <td>{{ strtoupper($d->observation ?? '—') }}</td>
                                                <td>
                                                    @if(!empty($d->fichier_pdf))
                                                        <a href="{{ asset('storage/'.$d->fichier_pdf) }}" target="_blank" class="btn btn-link btn-sm">Voir PDF</a>
                                                    @else — @endif
                                                </td>
                                                <td>
                                                    <a href="#" class="text-primary me-2"><i class="bi bi-pencil-fill"></i></a>
                                                    <a href="#" class="text-danger"><i class="bi bi-trash-fill"></i></a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="7" class="text-center text-muted">— Aucun diplôme civil enregistré —</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @endif

                    </div>
                </div>
            @endforeach


        </div>
        {{-- Section Infos Perso --}}
        <div class="card mb-3">
            <div class="card-header text-uppercase fw-bold">Infos Perso</div>
            <div class="card-body">
                {{-- Contenu des accordéons infos perso --}}
                @include('personnels.partials.edit.situationMatrimoniale')
                @include('personnels.partials.edit.enfant')
                @include('personnels.partials.edit.contactUrgence')
                @include('personnels.partials.edit.diplomeCivil')

                {{-- Bouton ÉDITER Infos Perso
                <a href="{{ route('personnels.editInfosPerso', $personnel->id) }}" class="btn btn-primary mt-2 w-100">
                    ÉDITER INFOS PERSO
                </a>--}}
            </div>
        </div>
    </div>
    <br><br><br><br>
    {{-- HISTORIQUES (orange) --}}
    {{-- Tous les accordéons d'Historiques --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-header bg-warning text-white fw-bold fs-2 text-center"><strong>HISTORIQUES</strong></div>
        <div class="card-body">
            @php
            $accordeonsHist = [
                ['title'=>'UNITÉS','list'=>$unitesList,'type'=>'unites'],
                ['title'=>'STAGES & FORMATIONS','list'=>$stagesList,'type'=>'stages'],
                ['title'=>'RÉCOMPENSES & DÉCORATIONS','list'=>$recompList,'type'=>'recompenses'],
                ['title'=>'PUNITIONS','list'=>$punitionsList,'type'=>'punitions'],
                ['title'=>'NOTATIONS ANNUELLES','list'=>$notationsList,'type'=>'notations'],
                ['title'=>'AVERTISSEMENTS','list'=>$avertList,'type'=>'avertissements']
            ];
            @endphp

            @foreach($accordeonsHist as $acc)
            <div x-data="{ open: false }" class="mb-2">
                <button @click="open = !open"
                    class="btn w-100 text-uppercase mb-1 fw-bold btn-outline-warning"
                    style="font-size:1.2rem;">
                    {{ $acc['title'] }}
                </button>
                <div x-show="open" x-transition x-cloak class="p-2 border rounded bg-light text-uppercase">

                    {{-- UNITÉS --}}
                    @if($acc['type']=='unites')
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm text-uppercase mb-0">
                            <thead>
                                <tr>
                                    <th>ANCIENNE UNITE</th>
                                    <th>FONCTION</th>
                                    <th>DATE DEBUT</th>
                                    <th>DATE FIN</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($acc['list'] as $u)
                                <tr>
                                    <td>{{ strtoupper($u->libelle_unite ?? $u->libelle ?? '—') }}</td>
                                    <td>{{ strtoupper($u->fonction ?? '—') }}</td>
                                    <td>{{ $u->date_debut?->format('d/m/Y') ?? '—' }}</td>
                                    <td>{{ $u->date_fin?->format('d/m/Y') ?? '—' }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('unites.edit', $u->id) }}" class="text-primary me-2" title="Modifier">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('unites.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cette unité ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0 m-0 text-danger" title="Supprimer">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center">— Aucune unité enregistrée —</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- STAGES & FORMATIONS --}}
                    @elseif($acc['type']=='stages')
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0 text-uppercase">
                            <thead>
                                <tr>
                                    <th>STAGE / FORMATION</th>
                                    <th>LIEU</th>
                                    <th>DATE DÉBUT</th>
                                    <th>DATE FIN</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($acc['list'] as $s)
                                <tr>
                                    <td>{{ strtoupper($s->libelle_stage_formation ?? $s->libelle ?? '—') }}</td>
                                    <td>{{ strtoupper($s->lieu_stage_formation ?? $s->lieu ?? '—') }}</td>
                                    <td>{{ $s->date_debut?->format('d/m/Y') ?? '—' }}</td>
                                    <td>{{ $s->date_fin?->format('d/m/Y') ?? '—' }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('stages_formations.edit', $s->id) }}" class="text-primary me-2" title="Modifier">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('stages_formations.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer ce stage ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0 m-0 text-danger" title="Supprimer">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center">— Aucun stage ou formation —</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- RÉCOMPENSES & DÉCORATIONS --}}
                    @elseif($acc['type']=='recompenses')
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>LIBELLÉ</th>
                                    <th>MOTIF</th>
                                    <th>TYPE</th>
                                    <th>DATE</th>
                                    <th>FICHIER</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($acc['list'] as $r)
                                <tr>
                                    <td>{{ strtoupper($r->libelle_recompense_decoration ?? $r->libelle ?? '—') }}</td>
                                    <td>{{ strtoupper($r->motif ?? '—') }}</td>
                                    <td>{{ strtoupper($r->type ?? '—') }}</td>
                                    <td>{{ $r->date?->format('d/m/Y') ?? '—' }}</td>
                                    <td>
                                        @if(!empty($r->fichier_pdf ?? $r->pdf_file))
                                            <a href="{{ asset('storage/'.($r->fichier_pdf ?? $r->pdf_file)) }}" target="_blank">Voir PDF</a>
                                        @else — @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('recompenses_decoration.edit', $r->id) }}" class="text-primary me-2" title="Modifier">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('recompenses_decoration.destroy', $r->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cette récompense ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0 m-0 text-danger" title="Supprimer">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="text-center">— Aucune récompense ou décoration —</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- PUNITIONS --}}
                    @elseif($acc['type']=='punitions')
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0 text-uppercase">
                            <thead>
                                <tr>
                                    <th>N° PUNITION</th>
                                    <th>DATE PUNITION</th>
                                    <th>JOUR D'ARRET DE RIGUEUR</th>
                                    <th>MOTIF</th>
                                    <th>LIBELLE</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($acc['list'] as $p)
                                <tr>
                                    <td>{{ strtoupper($p->num_punition ?? '—') }}</td>
                                    <td>{{ $p->date_punition?->format('d/m/Y') ?? '—' }}</td>
                                    <td>{{ $p->jours_arret ?? '—' }}</td>
                                    <td>{{ strtoupper($p->motif ?? '—') }}</td>
                                    <td>{{ strtoupper($p->libelle ?? '—') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('punitions.edit', $p->id) }}" class="text-primary me-2" title="Modifier">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('punitions.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cette punition ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0 m-0 text-danger" title="Supprimer">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="text-center">— Aucune punition enregistrée —</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- NOTATIONS --}}
                    @elseif($acc['type']=='notations')
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0 text-uppercase">
                            <thead>
                                <tr>
                                    <th>ANNEE</th>
                                    <th>PERIODE</th>
                                    <th>FONCTION</th>
                                    <th>NIVEAU</th>
                                    <th>APPRECIATION</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($acc['list'] as $n)
                                <tr>
                                    <td>{{ $n->annee ?? '—' }}</td>
                                    <td>{{ strtoupper($n->periode ?? '—') }}</td>
                                    <td>{{ strtoupper($n->fonction ?? '—') }}</td>
                                    <td>{{ strtoupper($n->niveau ?? '—') }}</td>
                                    <td>{{ strtoupper($n->appreciation ?? '—') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('notations.edit', $n->id) }}" class="text-primary me-2" title="Modifier">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('notations.destroy', $n->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cette notation ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0 m-0 text-danger" title="Supprimer">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="text-center">— Aucune notation enregistrée —</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- AVERTISSEMENTS --}}
                    @elseif($acc['type']=='avertissements')
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm mb-0 text-uppercase">
                            <thead>
                                <tr>
                                    <th>N° AVERTISSEMENT</th>
                                    <th>DATE</th>
                                    <th>MOTIF</th>
                                    <th>LIBELLE</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($acc['list'] as $a)
                                <tr>
                                    <td>{{ strtoupper($a->numero ?? '—') }}</td>
                                    <td>{{ $a->date?->format('d/m/Y') ?? '—' }}</td>
                                    <td>{{ strtoupper($a->motif ?? '—') }}</td>
                                    <td>{{ strtoupper($a->libelle ?? '—') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('avertissements.edit', $a->id) }}" class="text-primary me-2" title="Modifier">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <form action="{{ route('avertissements.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cet avertissement ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0 m-0 text-danger" title="Supprimer">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center">— Aucun avertissement —</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @endif
                </div>
            </div>
            @endforeach

        </div>
        {{-- Section Historique --}}
        <div class="card mb-3">
            <div class="card-header text-uppercase fw-bold">Historique</div>
            <div class="card-body">
                {{-- Tous les accordéons historiques --}}
                @include('personnels.partials.edit.unite')
                @include('personnels.partials.edit.stageFormation')
                @include('personnels.partials.edit.recompenseDecoration')
                @include('personnels.partials.edit.punition')
                @include('personnels.partials.edit.notation')
                @include('personnels.partials.edit.avertissement')

                {{-- Bouton ÉDITER Historique
                <a href="{{ route('personnels.editHistorique', $personnel->id) }}" class="btn btn-primary mt-2 w-100">
                    ÉDITER HISTORIQUE
                </a>--}}
            </div>
        </div>

    </div>

    {{-- Barre d'actions (une seule ligne) --}}
    <div class="d-flex mb-3">
        <a href="{{ route('personnels.index') }}" class="btn btn-secondary flex-grow-1 me-1">RETOUR</a>
        {{--<a href="{{ route('personnels.export.pdf') }}" target="_blank" class="btn btn-danger flex-grow-1 me-1">EXPORT PDF</a>
        <a href="{{ route('personnels.export.excel') }}" target="_blank" class="btn btn-success flex-grow-1 me-1">EXPORT EXCEL</a>
        <a href="{{ route('personnels.print') }}" target="_blank" class="btn btn-info flex-grow-1 me-1">IMPRIMER</a>--}}

        <form action="{{ route('personnels.destroy', $personnel->id) }}" method="POST" class="d-inline flex-grow-1 me-1">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-dark w-100" onclick="return confirm('Confirmer la suppression ?')">SUPPRIMER</button>
        </form>

        {{--<form action="{{ route('personnels.uploadPhoto', $personnel->id) }}" method="POST" enctype="multipart/form-data" class="d-inline flex-grow-1">
            @csrf
            <label for="photoUpload" class="btn btn-warning w-100 mb-0" style="cursor:pointer;">
                TÉLÉCHARGER PHOTO
            </label>
            <input type="file" name="photo" id="photoUpload" class="d-none" onchange="this.form.submit()">
        </form>--}}
    </div>

</div>
@endsection
