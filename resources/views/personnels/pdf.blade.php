<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste du personnel</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
        th {
            background: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Liste du personnel</h2>

    <table>
        <thead>
            <tr>
                <th>Grade</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Matricule</th>
                <th>Fonction</th>
                <th>Peloton</th>
                <th>Contact</th>
            </tr>
        </thead>
        <tbody>
            @foreach($personnels as $perso)
                <tr>
                    <td>{{ $perso->grade?->code }}</td>
                    <td>{{ $perso->nom }}</td>
                    <td>{{ $perso->prenom }}</td>
                    <td>{{ $perso->matricule }}</td>
                    <td>{{ $perso->fonction?->libelle }}</td>
                    <td>{{ $perso->peloton?->libelle }}</td>
                    <td>{{ $perso->contact }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
