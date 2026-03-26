<?php

namespace App\Exports;

use App\Models\Radio;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RadiosExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Radio::with(['area', 'responsable'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nro Serie',
            'Cod Patrimonial',
            'Marca',
            'Modelo',
            'Estado Operativo',
            'Área Actual',
            'Tipo de Área',
            'Responsable',
            'DNI Responsable'
        ];
    }

    public function map($radio): array
    {
        return [
            $radio->id,
            $radio->nro_serie,
            $radio->cod_patrimonial,
            $radio->marca,
            $radio->modelo,
            $radio->estado_operativo,
            $radio->area ? $radio->area->nombre : 'N/A',
            $radio->area ? ($radio->area->es_interna ? 'Interna' : 'Externa') : 'N/A',
            $radio->responsable ? $radio->responsable->nombres . ' ' . $radio->responsable->apellidos : 'Sin Asignar',
            $radio->responsable ? $radio->responsable->dni : 'N/A',
        ];
    }
}
