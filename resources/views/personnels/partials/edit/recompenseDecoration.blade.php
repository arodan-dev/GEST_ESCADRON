<table class="table table-bordered table-striped text-uppercase">
    <thead>
        <tr>
            <th>LIBELLE</th>
            <th>MOTIF</th>
            <th>TYPE</th>
            <th>DATE</th>
            <th>FICHIER</th>
            <th>ACTIONS</th>
        </tr>
    </thead>
    <tbody>
        @forelse($personnel->recompensesDecorations as $rec)
            <tr>
                <td>{{ $rec->libelle_recompense_decoration }}</td>
                <td>{{ $rec->motif }}</td>
                <td>{{ $rec->type }}</td>
                <td>{{ $rec->date?->format('d/m/Y') ?? '—' }}</td>
                <td>
                    @if($rec->pdf_file)
                        <a href="{{ asset('storage/'.$rec->pdf_file) }}" target="_blank">Voir</a>
                    @endif
                </td>
                <td>
                    <a href="#" class="me-2"><i class="bi bi-pencil-square"></i></a>
                    <a href="#"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">— Aucun enregistrement —</td></tr>
        @endforelse
    </tbody>
</table>
<div class="text-end">
    <button class="btn btn-primary btn-sm">AJOUTER</button>
</div>
