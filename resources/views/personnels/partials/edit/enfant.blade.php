<table class="table table-bordered table-striped text-uppercase">
    <thead>
        <tr>
            <th>NOM</th>
            <th>PRÉNOM</th>
            <th>DATE DE NAISSANCE</th>
            <th>LIEU DE NAISSANCE</th>
            <th>N° EXTRAIT</th>
            <th>FICHIER EXTRAIT</th>
            <th>ACTIONS</th>
        </tr>
    </thead>
    <tbody>
        @forelse($personnel->enfants as $enfant)
            <tr>
                <td>{{ $enfant->nom }}</td>
                <td>{{ $enfant->prenom }}</td>
                <td>{{ $enfant->date_naissance?->format('d/m/Y') ?? '—' }}</td>
                <td>{{ $enfant->lieu_naissance }}</td>
                <td>{{ $enfant->numero_extrait }}</td>
                <td>
                    @if($enfant->fichier_extrait)
                        <a href="{{ asset('storage/'.$enfant->fichier_extrait) }}" target="_blank">Voir</a>
                    @endif
                </td>
                <td>
                    <a href="#" class="me-2"><i class="bi bi-pencil-square"></i></a>
                    <a href="#"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">— Aucun enfant enregistré —</td></tr>
        @endforelse
    </tbody>
</table>
<div class="text-end">
    <button class="btn btn-primary btn-sm">AJOUTER</button>
</div>
