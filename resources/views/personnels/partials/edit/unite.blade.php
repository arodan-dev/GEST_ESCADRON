<table class="table table-bordered table-striped text-uppercase">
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
        @forelse($personnel->unites as $unite)
            <tr>
                <td>{{ $unite->libelle_unite }}</td>
                <td>{{ $unite->fonction }}</td>
                <td>{{ $unite->date_debut?->format('d/m/Y') ?? '—' }}</td>
                <td>{{ $unite->date_fin?->format('d/m/Y') ?? '—' }}</td>
                <td>
                    <a href="#" class="me-2"><i class="bi bi-pencil-square"></i></a>
                    <a href="#"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">— Aucun enregistrement —</td></tr>
        @endforelse
    </tbody>
</table>
<div class="text-end">
    <button class="btn btn-primary btn-sm">AJOUTER</button>
</div>
