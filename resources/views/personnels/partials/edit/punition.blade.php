<table class="table table-bordered table-striped text-uppercase">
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
        @forelse($personnel->punitions as $pun)
            <tr>
                <td>{{ $pun->num_punition }}</td>
                <td>{{ $pun->date_punition?->format('d/m/Y') ?? '—' }}</td>
                <td>{{ $pun->jours_arret_rigueur }}</td>
                <td>{{ $pun->motif }}</td>
                <td>{{ $pun->libelle_punition }}</td>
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
