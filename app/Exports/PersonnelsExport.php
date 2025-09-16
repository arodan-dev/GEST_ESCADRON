<?php

namespace App\Exports;

use App\Models\Personnel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PersonnelsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * Retourne les données
     */
    public function collection()
    {
        return Personnel::with(['grade','fonction','peloton'])
            ->orderBy('id', 'asc')
            ->get();
    }

    /**
     * Mapping des colonnes (ordre des données)
     */
    public function map($personnel): array
    {
        return [
            $personnel->grade?->code,
            $personnel->nom,
            $personnel->prenom,
            $personnel->matricule,
            $personnel->fonction?->libelle,
            $personnel->peloton?->libelle,
            $personnel->contact,
        ];
    }

    /**
     * Titres des colonnes
     */
    public function headings(): array
    {
        return [
            'Grade',
            'Nom',
            'Prénom',
            'Matricule',
            'Fonction',
            'Peloton',
            'Contact',
        ];
    }
}
