<?php

namespace App\Imports;

use App\Models\Area;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AreasImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        if (empty($row['nombre'])) {
            return null;
        }

        $esInterna = true;
        $esInternaStr = strtolower($row['es_interna'] ?? 'sí');
        if (in_array($esInternaStr, ['no', '0', 'falso', 'false'])) {
            $esInterna = false;
        }

        $telefono = trim($row['telefono'] ?? '');
        if ($telefono === '') $telefono = null;

        if ($esInterna) {
            if ($telefono) {
                // Actualizar teléfono central en todas las demás áreas internas
                Area::where('es_interna', true)->update(['telefono' => $telefono]);
            } else {
                // Heredar teléfono de otra área interna si existe
                $firstInternal = Area::where('es_interna', true)->whereNotNull('telefono')->first();
                if ($firstInternal) {
                    $telefono = $firstInternal->telefono;
                }
            }
        }

        $area = Area::firstOrNew(['nombre' => $row['nombre']]);
        
        $area->fill([
            'es_interna'       => $esInterna,
            'telefono'         => $telefono,
            'anexo_jefe'       => $row['anexo_jefe'] ?? null,
            'anexo_secretaria' => $row['anexo_secretaria'] ?? null,
        ]);

        return $area;
    }
}
