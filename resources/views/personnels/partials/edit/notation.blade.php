<table class="table table-bordered table-striped text-uppercase">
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
        @forelse($personnel->notations as $note)
            <tr>
                <td>{{ $note->annee_notation }}</td>
                <td>{{ $note->periode_notation }}</td>
                <td>{{ $note->fonction_notation }}</td>
                <td>{{ $note->niveau_notation }}</td>
                <td>{{ $note->appreciation_notation }}</td>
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
