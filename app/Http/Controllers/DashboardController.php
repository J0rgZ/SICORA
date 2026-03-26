<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Movimiento;
use App\Models\Radio;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->rol === 'admin') {
            $totalRadios   = Radio::count();
            $operativos    = Radio::where('estado_operativo', 'Operativo')->count();
            $enPrestamo    = Movimiento::where('tipo_movimiento', 'prestamo')->count();
            $malogrados    = Radio::whereNotIn('estado_operativo', ['Operativo'])->count();
            $totalUsuarios = User::count();
            $totalAreas    = Area::count();
            $prestamosRecientes = Movimiento::with(['radio', 'destino', 'areaDestino'])
                ->where('tipo_movimiento', 'prestamo')
                ->latest('fecha_movimiento')
                ->limit(5)
                ->get();

            return view('dashboard.admin', compact(
                'totalRadios', 'operativos', 'enPrestamo', 'malogrados',
                'totalUsuarios', 'totalAreas', 'prestamosRecientes'
            ));
        }

        if ($user->rol === 'operador') {
            return redirect()->route('operator.dashboard');
        }

        return redirect()->route('user.dashboard');
    }
}
