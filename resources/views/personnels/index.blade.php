@extends('layouts.app')



@section('content')
<div class="container-fluid py">

    @section('page_title', "ETAT NOMINATIF DU PERSONNEL DE L'ESCADRON 1/9 ODIENNE")

    {{-- Barre d’actions --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">

        {{-- Recherche --}}
        <form method="GET" action="{{ route('personnels.index') }}" class="d-flex">
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control"
                       placeholder="Rechercher : nom, prénom, matricule, grade, fonction, peloton">
                <button class="btn btn-primary" type="submit">Rechercher</button>
            </div>
        </form>

        {{-- Boutons --}}
        <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-md-0">
            <a href="{{ route('personnels.create') }}" class="btn btn-success shadow-sm">
                <i class="bi bi-person-plus me-1"></i> Ajouter
            </a>
            {{--<a href="{{ route('personnels.export.pdf') }}" class="btn btn-outline-danger shadow-sm" title="Exporter PDF">
                <i class="bi bi-filetype-pdf"></i>
            </a>
            <a href="{{ route('personnels.export.excel') }}" class="btn btn-outline-success shadow-sm" title="Exporter Excel">
                <i class="bi bi-filetype-xlsx"></i>
            </a>
            <a href="{{ route('personnels.print') }}" class="btn btn-outline-secondary shadow-sm" title="Imprimer">
                <i class="bi bi-printer"></i>
            </a>--}}
        </div>
    </div>

    {{-- Tableau --}}
    <div class="table-responsive shadow-sm rounded bg-white">
        <table class="table table-bordered table-hover align-middle mb-0 tt-upper text-center">
            <thead class="table-dark">
                <tr>
                    <th style="width: 5%; white-space: nowrap;">N°</th>
                    <th style="width: 8%; white-space: nowrap;">GRADE</th>
                    <th style="width: 12%; white-space: nowrap;">NOM</th>
                    <th style="width: 20%; white-space: nowrap;">PRÉNOM</th>
                    <th style="width: 12%; white-space: nowrap;">MATRICULE</th>
                    <th style="width: 15%; white-space: nowrap;">FONCTION</th>
                    <th style="width: 12%; white-space: nowrap;">PELOTON</th>
                    <th style="width: 12%; white-space: nowrap;">CONTACTS</th>
                    <th style="width: 9%; white-space: nowrap;">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($personnels as $p)
                    <tr>
                        {{-- Colonne N° --}}
                        <td style="white-space: nowrap;">
                            {{ $loop->iteration + ($personnels->currentPage() - 1) * $personnels->perPage() }}
                        </td>

                        <td style="white-space: nowrap;">{{ $p->grade?->code ?? '—' }}</td>
                        <td style="white-space: nowrap;">{{ $p->nom }}</td>
                        <td style="white-space: nowrap; text-align: left;">{{ $p->prenom }}</td>
                        <td style="white-space: nowrap;">
                            @if ($p->grade && in_array($p->grade->code, ['LCL','CEN','CNE','LTN','SLT'], true))
                                SM
                            @else
                                {{ $p->matricule ?? '—' }}
                            @endif
                        </td>
                        <td style="white-space: nowrap;">{{ $p->fonction?->abr ?? '—' }}</td>
                        <td style="white-space: nowrap;">{{ $p->peloton?->abr ?? '—' }}</td>
                        <td style="white-space: nowrap;">{{ $p->contact ?? '—' }}</td>
                        <td style="white-space: nowrap;">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('personnels.show', ['personnel' => $p->id]) }}" class="btn btn-primary">
                                    Voir
                                </a>
                                <a href="{{ route('personnels.edit', $p->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('personnels.destroy', $p->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Supprimer ce gendarme ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Bas de page --}}
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div class="text-muted small">
            Affichage des résultats
            <span class="fw-bold">{{ $personnels->firstItem() }}</span>
            à
            <span class="fw-bold">{{ $personnels->lastItem() }}</span>
            sur
            <span class="fw-bold">{{ $personnels->total() }}</span>
        </div>
        <div>
            {{ $personnels->appends(request()->except('page'))->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<style>
    .tt-upper td, .tt-upper th { text-transform: uppercase; }
</style>
@endsection
