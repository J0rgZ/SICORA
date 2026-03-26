<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

try {
    Schema::table('movimientos', function (Blueprint $table) {
        $table->dropForeign(['transaccion_id']);
    });
} catch (\Exception $e) {}
try {
    Schema::table('movimientos', function (Blueprint $table) {
        $table->dropColumn('transaccion_id');
    });
} catch (\Exception $e) { echo "No transaccion_id in movimientos\n"; }

try {
    Schema::table('documentos', function (Blueprint $table) {
        $table->dropForeign(['transaccion_id']);
    });
} catch (\Exception $e) {}
try {
    Schema::table('documentos', function (Blueprint $table) {
        $table->dropColumn('transaccion_id');
    });
} catch (\Exception $e) { echo "No transaccion_id in documentos\n"; }

echo "Columns dropped.\n";
