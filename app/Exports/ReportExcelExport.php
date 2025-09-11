<?php

namespace App\Exports;

use App\Models\Report;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportExcelExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return Report::all();
    }

    public function headings(): array
    {
        return [
            'Autor',
            'Título',
            'Editora',
            'Edição',
            'Ano Publicação',
            'Valor (R$)',
            'Assuntos'
        ];
    }
}
