<table class="table table-bordered table-striped text-uppercase">
    <thead>
        <tr>
            <th>ÉTAT</th>
            <th>NOM CONJOINT</th>
            <th>PRÉNOM CONJOINT</th>
            <th>CONTACTS CONJOINT</th>
            <th>DATE MARIAGE</th>
            <th>LIEU MARIAGE</th>
            <th>N° ACTE</th>
            <th>FICHIER ACTE</th>
            <th>ACTIONS</th>
        </tr>
    </thead>
    <tbody>
        @forelse($personnel->situationMatrimoniale as $item)
            <tr>
                <td>{{ $item->etat }}</td>
                <td>{{ $item->nom_conjoint }}</td>
                <td>{{ $item->prenom_conjoint }}</td>
                <td>{{ $item->contacts_conjoint }}</td>
                <td>{{ $item->date_mariage?->format('d/m/Y') ?? '—' }}</td>
                <td>{{ $item->lieu_mariage }}</td>
                <td>{{ $item->numero_acte }}</td>
                <td>
                    @if($item->fichier_acte)
                        <a href="{{ asset('storage/'.$item->fichier_acte) }}" target="_blank">Voir</a>
                    @endif
                </td>
                <td>
                    <a href="#" class="me-2"><i class="bi bi-pencil-square"></i></a>
                    <a href="#"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="9" class="text-center">— Aucun enregistrement —</td></tr>
        @endforelse
    </tbody>
</table>
<div class="text-end">
    <button class="btn btn-primary btn-sm">AJOUTER</button>
</div>
