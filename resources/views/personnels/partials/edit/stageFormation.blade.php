<table class="table table-bordered table-striped text-uppercase">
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
        @forelse($personnel->stagesFormations as $stage)
            <tr>
                <td>{{ $stage->libelle_stage_formation }}</td>
                <td>{{ $stage->lieu_stage_formation }}</td>
                <td>{{ $stage->date_debut?->format('d/m/Y') ?? '—' }}</td>
                <td>{{ $stage->date_fin?->format('d/m/Y') ?? '—' }}</td>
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
