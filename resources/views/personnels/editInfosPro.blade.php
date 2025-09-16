{{-- Diplômes militaires (Alpine) --}}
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
                        <th>FICHIER PDF</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($personnel->diplomesMilitaires as $diplome)
                        <tr>
                            <td>{{ strtoupper($diplome->libelle ?? '—') }}</td>
                            <td>{{ strtoupper($diplome->matricule ?? $personnel->matricule ?? '—') }}</td>
                            <td>{{ strtoupper($diplome->structure_formation ?? '—') }}</td>
                            <td>{{ $diplome->date_obtention?->format('d/m/Y') ?? '—' }}</td>
                            <td>{{ strtoupper($diplome->observation ?? '—') }}</td>
                            <td>
                                @if(!empty($diplome->fichier_pdf))
                                    <a href="{{ asset('storage/' . $diplome->fichier_pdf) }}" target="_blank">Voir PDF</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('diplomes_militaires.edit', $diplome->id) }}" class="text-primary me-2">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <form action="{{ route('diplomes_militaires.destroy', $diplome->id) }}" method="POST" class="d-inline">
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
                            <td colspan="7" class="text-center text-muted">— Aucun diplôme militaire enregistré —</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
