<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaccion extends Model
{
    protected $table = 'transacciones';

    protected $fillable = [
        'tipo_transaccion',
        'usuario_origen_id',
        'usuario_destino_id',
        'area_destino_id',
        'operador_id',
        'fecha_transaccion'
    ];

    protected $casts = [
        'fecha_transaccion' => 'datetime',
    ];

    public function movimientos()
    {
        return $this->hasMany(Movimiento::class);
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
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
}
