<?php

namespace App\Imports;

use App\Models\Area;
use App\Models\Radio;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class RadiosImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        if (!isset($row['nro_serie'])) return null;
        
        // Create or get Area
        $areaName = $row['area'] ?? 'Almacén Central';
        $esInterna = isset($row['es_interna']) ? filter_var($row['es_interna'], FILTER_VALIDATE_BOOLEAN) : true;
        
        $area = Area::firstOrCreate(
            ['nombre' => $areaName],
            ['es_interna' => $esInterna]
        );

        // Create or update Radio
        return Radio::updateOrCreate(
            ['nro_serie' => $row['nro_serie']],
            [
                'cod_patrimonial' => $row['cod_patrimonial'] ?? null,
                'marca' => $row['marca'] ?? 'Motorola',
                'modelo' => $row['modelo'] ?? 'DEP450',
                'estado_operativo' => $row['estado_operativo'] ?? 'Operativo',
                'area_actual_id' => $area->id,
            ]
        );
    }
}
