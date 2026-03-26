<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Radio;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Equipos actualmente asignados al usuario
        $radiosAsignadas = Radio::with('area')
            ->where('responsable_actual_id', $user->id)
            ->get();

        // Historial de movimientos donde el usuario participó
        $movimientos = Movimiento::with(['radio.area', 'origen', 'destino', 'areaDestino', 'documentos'])
            ->where(function(\Illuminate\Database\Eloquent\Builder $query) use ($user) {
                $query->where('usuario_origen_id', $user->id)
                      ->orWhere('usuario_destino_id', $user->id);
            })
            ->latest('fecha_movimiento')
            ->paginate(15);

        return view('user.dashboard', compact('radiosAsignadas', 'movimientos'));
    }
}
