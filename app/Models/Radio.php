<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Radio extends Model
{
    protected $fillable = [
        'nro_serie',
        'cod_patrimonial',
        'marca',
        'modelo',
        'estado_operativo',
        'ubicacion_fisica',
        'area_actual_id',
        'responsable_actual_id',
        'observaciones',
        'proyecto_origen',
        'estado_control',
        'inc_bateria',
        'inc_antena',
        'inc_cargador',
        'inc_power_supply',
        'inc_belt_clip'
    ];

    protected $casts = [
        'inc_bateria' => 'boolean',
        'inc_antena' => 'boolean',
        'inc_cargador' => 'boolean',
        'inc_power_supply' => 'boolean',
        'inc_belt_clip' => 'boolean',
    ];

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_actual_id');
    }

    public function responsable()
    {
        return $this->belongsTo(User::class, 'responsable_actual_id');
    }

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }
    
    public function solicitudesCambio()
    {
        return $this->hasMany(SolicitudCambio::class);
    }
}
