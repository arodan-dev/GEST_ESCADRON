{{-- resources/views/exports/etat_nominatif_pdf.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>État Nominatif du Personnel</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
    </style>
</head>
<body>
    <h2>État Nominatif du Personnel</h2>

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Grade</th>
                <th>Fonction</th>
                <th>Matricule</th>
            </tr>
        </thead>
        <tbody>
            @foreach($personnels as $personnel)
                <tr>
                    <td>{{ $personnel->nom }}</td>
                    <td>{{ $personnel->prenom }}</td>
                    <td>{{ $personnel->grade?->libelle }}</td>
                    <td>{{ $personnel->fonction?->libelle }}</td>
                    <td>{{ $personnel->matricule }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
