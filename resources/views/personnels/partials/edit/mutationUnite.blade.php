<table class="table table-bordered table-striped text-uppercase">
    <thead>
        <tr>
            <th>Numéro message de mutation</th>
            <th>Date message de mutation</th>
            <th>N° message de disponibilité</th>
            <th>Date message de disponibilité</th>
            <th>PDF</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($personnel->mutation as $mutation)
            <tr>
                <td>{{ $mutation->numero_message_mutation }}</td>
                <td>{{ $mutation->date_message_mutation?->format('d/m/Y') ?? '—' }}</td>
                <td>{{ $mutation->numero_message_disponibilite }}</td>
                <td>{{ $mutation->date_message_disponibilite?->format('d/m/Y') ?? '—' }}</td>
                <td>
                    @if($mutation->pdf)
                        <a href="{{ asset('storage/'.$mutation->pdf) }}" target="_blank">Voir</a>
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
