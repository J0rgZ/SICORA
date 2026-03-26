<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $radio = \App\Models\Radio::first();
    $user = \App\Models\User::where('dni','71475177')->first();
    
    // Create a dummy loan if it doesn't have an active one
    $m = \App\Models\Movimiento::create([
        'radio_id' => $radio->id, 
        'usuario_origen_id' => $user->id, 
        'usuario_destino_id' => $user->id, 
        'area_destino_id' => 1, 
        'tipo_movimiento' => 'prestamo', 
        'fecha_movimiento' => now(), 
        'operador_id' => $user->id
    ]);
    
    // Create an Acta for it
    \App\Models\Documento::create([
        'movimiento_id' => $m->id, 
        'tipo_documento' => 'acta', 
        'nro_documento' => 'ACTA-00001'
    ]);
    
    echo "Movimiento ID: " . $m->id;
} catch (Exception $e) {
    echo $e->getMessage();
}
