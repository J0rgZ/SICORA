<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Movimiento;
use App\Models\Radio;
use App\Models\SolicitudCambio;
use App\Models\User;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function showQrForm($radio_id)
    {
        $radio = Radio::with('responsable', 'area')->findOrFail($radio_id);
        $areas = Area::all();
        
        return view('public.qr-request', compact('radio', 'areas'));
    }

    public function submitQrForm(Request $request, $radio_id)
    {
        $request->validate([
            'nuevo_dni' => 'required|string|size:8',
            'nuevo_nombre' => 'required|string',
            'nueva_area_id' => 'required|exists:areas,id'
        ]);

        $radio = Radio::findOrFail($radio_id);

        SolicitudCambio::create([
            'radio_id' => $radio->id,
            'usuario_actual_id' => $radio->responsable_actual_id,
            'nuevo_dni' => $request->nuevo_dni,
            'nuevo_nombre' => $request->nuevo_nombre,
            'nueva_area_id' => $request->nueva_area_id,
            'estado' => 'pendiente'
        ]);

        return redirect()->back()->with('success', 'Tu solicitud de cambio de responsable ha sido enviada con éxito. Será procesada por Operaciones.');
    }

    public function history(Request $request)
    {
        $dni = $request->input('dni');
        $movimientos = collect();
        $user = null;

        if ($dni) {
            $user = User::where('dni', $dni)->first();
            if ($user) {
                // Return all movements where the user was the destination (receiver)
                $movimientos = Movimiento::where('usuario_destino_id', $user->id)
                                ->with(['radio', 'areaDestino', 'documentos'])
                                ->latest('fecha_movimiento')
                                ->get();
            }
        }

        return view('public.history', compact('movimientos', 'dni', 'user'));
    }
}
