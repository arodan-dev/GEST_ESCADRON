<table class="table table-bordered table-striped text-uppercase">
    <thead>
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
        @forelse($personnel->diplomesMilitaires as $diplome)
            <tr>
                <td>{{ $diplome->diplome }}</td>
                <td>{{ $diplome->matricule }}</td>
                <td>{{ $diplome->structure_formation }}</td>
                <td>{{ $diplome->date_obtention?->format('d/m/Y') ?? '—' }}</td>
                <td>{{ $diplome->observation }}</td>
                <td>{{ $diplome->message_diplome_militaire }}</td>
                <td>
                    @if($diplome->fichier_pdf)
                        <a href="{{ asset('storage/'.$diplome->fichier_pdf) }}" target="_blank">Voir</a>
                    @endif
                </td>
                <td>
                    <a href="#" class="me-2"><i class="bi bi-pencil-square"></i></a>
                    <a href="#"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center">— Aucun diplôme militaire —</td></tr>
        @endforelse
    </tbody>
</table>
<div class="text-end">
    <button class="btn btn-primary btn-sm">AJOUTER</button>
</div>
