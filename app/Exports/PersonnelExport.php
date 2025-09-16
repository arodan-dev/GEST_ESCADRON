<?php

namespace App\Exports;

use App\Models\Personnel;
use Maatwebsite\Excel\Concerns\FromCollection;

class PersonnelExport implements FromCollection
{
    public function collection()
    {
        return Personnel::with(['grade','fonction','peloton'])->get();
    }
}
