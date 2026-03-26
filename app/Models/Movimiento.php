<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    protected $fillable = [
        'transaccion_id',
        'radio_id',
        'usuario_origen_id',
        'usuario_destino_id',
        'area_destino_id',
        'tipo_movimiento',
        'fecha_movimiento',
        'operador_id',
        'fecha_retorno_esperada',
        'fecha_retorno_real',
        'condicion_entrega',
        'condicion_devolucion'
    ];

    protected $casts = [
        'fecha_movimiento' => 'datetime',
        'fecha_retorno_esperada' => 'date',
        'fecha_retorno_real' => 'date',
    ];

    public function radio()
    {
        return $this->belongsTo(Radio::class);
    }

    public function transaccion()
    {
        return $this->belongsTo(Transaccion::class);
    }

    public function origen()
    {
        return $this->belongsTo(User::class, 'usuario_origen_id');
    }

    public function destino()
    {
        return $this->belongsTo(User::class, 'usuario_destino_id');
    }

    public function areaDestino()
    {
        return $this->belongsTo(Area::class, 'area_destino_id');
    }

    public function operador()
    {
        return $this->belongsTo(User::class, 'operador_id');
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }
}
