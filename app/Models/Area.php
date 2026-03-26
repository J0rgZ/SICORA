<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = ['nombre', 'es_interna', 'telefono', 'anexo_jefe', 'anexo_secretaria'];

    protected $casts = [
        'es_interna' => 'boolean',
    ];

    public function radios()
    {
        return $this->hasMany(Radio::class, 'area_actual_id');
    }
}
