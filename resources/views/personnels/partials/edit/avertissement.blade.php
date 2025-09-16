<table class="table table-bordered table-striped text-uppercase">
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
        @forelse($personnel->avertissements as $avert)
            <tr>
                <td>{{ $avert->numero_avertissement }}</td>
                <td>{{ $avert->date_avertissement?->format('d/m/Y') ?? '—' }}</td>
                <td>{{ $avert->motif }}</td>
                <td>{{ $avert->libelle_avertissement }}</td>
                <td>
                    <a href="#" class="me-2"><i class="bi bi-pencil-square"></i></a>
                    <a href="#"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">— Aucun avertissement —</td></tr>
        @endforelse
    </tbody>
</table>
<div class="text-end">
    <button class="btn btn-primary btn-sm">AJOUTER</button>
</div>
