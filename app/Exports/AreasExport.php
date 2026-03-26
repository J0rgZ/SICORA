<?php

namespace App\Exports;

use App\Models\Area;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AreasExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Area::all();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Es Interna',
            'Teléfono',
            'Anexo Jefe',
            'Anexo Secretaria'
        ];
    }

    /**
    * @param Area $area
    */
    public function map($area): array
    {
        return [
            $area->id,
            $area->nombre,
            $area->es_interna ? 'Sí' : 'No',
            $area->telefono,
            $area->anexo_jefe,
            $area->anexo_secretaria,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
        ];
    }
}
