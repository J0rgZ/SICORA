<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Radio;
use App\Models\Transaccion;
use App\Models\Movimiento;
use App\Models\Documento;
use App\Models\User;
use App\Models\Area;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class MassiveTransactionController extends Controller
{
    // Flujo A: Muestra la vista de Ingreso Masivo (Patrimonio -> OTI)
    public function showIngresoMasivo()
    {
        return view('admin.massive.ingreso_masivo');
    }

    // Flujo A: Procesa el Ingreso Masivo
    public function processIngresoMasivo(Request $request)
    {
        $request->validate([
            'nro_guia' => 'required|string|max:255',
            'codigos' => 'required|string'
        ]);

        $codigosList = array_map('trim', explode(',', $request->codigos));
        $radios = Radio::whereIn('cod_patrimonial', $codigosList)
                    ->orWhereIn('nro_serie', $codigosList)
                    ->get();

        if ($radios->isEmpty()) {
            return back()->with('error', 'No se encontraron radios con los códigos proporcionados.');
        }

        DB::beginTransaction();
        try {
            $transaccion = Transaccion::create([
                'tipo_transaccion' => 'ingreso_masivo_oti',
                'operador_id' => Auth::id(),
                'fecha_transaccion' => now(),
            ]);

            foreach ($radios as $radio) {
                // Actualizar estado fisico
                $radio->update(['ubicacion_fisica' => 'EN_OTI']);

                // Registrar movimiento ligado a la transaccion
                Movimiento::create([
                    'transaccion_id' => $transaccion->id,
                    'radio_id' => $radio->id,
                    'usuario_destino_id' => Auth::id(), // Recibe administrador actual
                    'area_destino_id' => 1, // Asumiendo ID 1 es OTI. TODO: Ajustar a Area OTI real
                    'tipo_movimiento' => 'devolucion', // o 'ingreso' dependiendo de ENUMS
                    'fecha_movimiento' => now(),
                    'operador_id' => Auth::id(),
                ]);
            }

            // Registrar Documento (Guia)
            Documento::create([
                'transaccion_id' => $transaccion->id,
                'tipo_documento' => 'guia',
                'nro_documento' => $request->nro_guia,
            ]);

            DB::commit();
            return redirect()->route('admin.inventory')->with('success', 'Ingreso masivo registrado correctamente. ' . $radios->count() . ' radios actualizadas.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar el ingreso: ' . $e->getMessage());
        }
    }

    // Flujo B: Muestra la vista de Préstamo Masivo
    public function showPrestamoMasivo()
    {
        $radiosDisponibles = Radio::where('ubicacion_fisica', 'EN_OTI')->get();
        $areas = Area::all();
        return view('operator.massive.prestamo_masivo', compact('radiosDisponibles', 'areas'));
    }

    // Flujo B: Procesa el Préstamo Masivo
    public function processPrestamoMasivo(Request $request)
    {
        $request->validate([
            'dni' => 'required|string',
            'area_destino_id' => 'required|exists:areas,id',
            'radio_ids' => 'required|array|min:1',
            'radio_ids.*' => 'exists:radios,id'
        ]);

        $usuario_destino = User::where('dni', $request->dni)->first();
        if (!$usuario_destino) {
            return back()->with('error', 'Usuario destino no encontrado con ese DNI.');
        }

        DB::beginTransaction();
        try {
            $transaccion = Transaccion::create([
                'tipo_transaccion' => 'prestamo_masivo',
                'usuario_destino_id' => $usuario_destino->id,
                'area_destino_id' => $request->area_destino_id,
                'operador_id' => Auth::id(),
                'fecha_transaccion' => now(),
            ]);

            foreach ($request->radio_ids as $radio_id) {
                $radio = Radio::find($radio_id);
                if ($radio->ubicacion_fisica !== 'EN_OTI') {
                    throw new \Exception("La radio {$radio->cod_patrimonial} no está disponible.");
                }

                $radio->update(['ubicacion_fisica' => 'PRESTADO']);

                Movimiento::create([
                    'transaccion_id' => $transaccion->id,
                    'radio_id' => $radio->id,
                    'usuario_destino_id' => $usuario_destino->id,
                    'area_destino_id' => $request->area_destino_id,
                    'tipo_movimiento' => 'prestamo',
                    'fecha_movimiento' => now(),
                    'operador_id' => Auth::id(),
                ]);
            }

            // Generar número de acta único (ej. ACT-MAS-20260325-1234)
            $nro_acta = 'ACT-MAS-' . date('Ymd') . '-' . rand(1000, 9999);

            Documento::create([
                'transaccion_id' => $transaccion->id,
                'tipo_documento' => 'acta',
                'nro_documento' => $nro_acta,
            ]);

            DB::commit();
            // TODO: Podriamos redirigir al download del Acta generada
            return redirect()->route('operator.dashboard')->with('success', 'Préstamo masivo registrado correctamente. Nro Acta: ' . $nro_acta);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar el préstamo: ' . $e->getMessage());
        }
    }

    // Flujo C: Regularización (De Acta a Guía)
    public function regularizeGuia(Request $request, Transaccion $transaccion)
    {
        $request->validate([
            'nro_guia' => 'required|string|max:255',
            'pdf_guia' => 'required|file|mimes:pdf|max:5120',
        ]);

        if ($request->hasFile('pdf_guia')) {
            $path = $request->file('pdf_guia')->store('documentos', 'public');
            
            Documento::create([
                'transaccion_id' => $transaccion->id,
                'tipo_documento' => 'guia',
                'nro_documento' => $request->nro_guia,
                'ruta_pdf_escaneado' => $path,
            ]);

            return back()->with('success', 'Guía regularizada y adjuntada correctamente.');
        }

        return back()->with('error', 'Error al subir el archivo.');
    }

    // Descarga de PDF Acta Masiva
    public function downloadActaMasiva(Transaccion $transaccion)
    {
        $transaccion->load(['movimientos.radio', 'origen', 'destino', 'areaDestino', 'operador']);
        $pdf = Pdf::loadView('pdf.acta_masiva', compact('transaccion'));
        return $pdf->download('ACTA-MASIVA-' . $transaccion->id . '.pdf');
    }
}
