<table class="table table-bordered table-striped text-uppercase">
    <thead>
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
        @forelse($personnel->diplomes as $diplome)
            <tr>
                <td>{{ $diplome->matricule }}</td>
                <td>{{ $diplome->diplome }}</td>
                <td>{{ $diplome->option }}</td>
                <td>{{ $diplome->date_obtention?->format('d/m/Y') ?? '—' }}</td>
                <td>{{ $diplome->observation }}</td>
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
            <tr><td colspan="7" class="text-center">— Aucun diplôme civil —</td></tr>
        @endforelse
    </tbody>
</table>
<div class="text-end">
    <button class="btn btn-primary btn-sm">AJOUTER</button>
</div>
