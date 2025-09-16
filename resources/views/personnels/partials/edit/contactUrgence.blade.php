<table class="table table-bordered table-striped text-uppercase">
    <thead>
        <tr>
            <th>NOM</th>
            <th>PRÉNOM</th>
            <th>GENRE</th>
            <th>AFFILIATION</th>
            <th>CONTACT (PLUSIEURS)</th>
            <th>LIEU HABITATION</th>
            <th>ACTIONS</th>
        </tr>
    </thead>
    <tbody>
        @forelse($personnel->contactsUrgence as $contact)
            <tr>
                <td>{{ $contact->nom }}</td>
                <td>{{ $contact->prenom }}</td>
                <td>{{ $contact->genre }}</td>
                <td>{{ $contact->affiliation }}</td>
                <td>{{ $contact->contacts }}</td>
                <td>{{ $contact->lieu_habitation }}</td>
                <td>
                    <a href="#" class="me-2"><i class="bi bi-pencil-square"></i></a>
                    <a href="#"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">— Aucun contact enregistré —</td></tr>
        @endforelse
    </tbody>
</table>
<div class="text-end">
    <button class="btn btn-primary btn-sm">AJOUTER</button>
</div>
