<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    protected $fillable = [
        'transaccion_id',
        'movimiento_id',
        'tipo_documento',
        'nro_documento',
        'ruta_pdf_escaneado'
    ];

    public function movimiento()
    {
        return $this->belongsTo(Movimiento::class);
    }

    public function transaccion()
    {
        return $this->belongsTo(Transaccion::class);
    }
}
