<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudCambio extends Model
{
    protected $table = 'solicitudes_cambio';

    protected $fillable = [
        'radio_id',
        'usuario_actual_id',
        'nuevo_dni',
        'nuevo_nombre',
        'nueva_area_id',
        'estado'
    ];

    public function radio()
    {
        return $this->belongsTo(Radio::class);
    }

    public function usuarioActual()
    {
        return $this->belongsTo(User::class, 'usuario_actual_id');
    }

    public function nuevaArea()
    {
        return $this->belongsTo(Area::class, 'nueva_area_id');
    }
}
