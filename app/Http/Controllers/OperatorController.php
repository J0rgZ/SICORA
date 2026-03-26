<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Documento;
use App\Models\Movimiento;
use App\Models\Radio;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class OperatorController extends Controller
{
    public function dashboard()
    {
        $radios = Radio::with(['area', 'responsable', 'movimientos' => function($q) {
            $q->where('tipo_movimiento', 'prestamo')->latest('id');
        }])->latest()->take(20)->get();
        return view('operator.dashboard', compact('radios'));
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $radios = Radio::where('nro_serie', 'LIKE', "%{$query}%")
                    ->orWhere('cod_patrimonial', 'LIKE', "%{$query}%")
                    ->with(['area', 'responsable', 'movimientos' => function($q) {
                        $q->where('tipo_movimiento', 'prestamo')->latest('id');
                    }])
                    ->get();
        return view('operator.dashboard', compact('radios', 'query'));
    }

    public function createLoan($radio_id)
    {
        $radio = Radio::with('area', 'responsable')->findOrFail($radio_id);
        $areas = Area::all();
        // The view will now dynamically build the user from DNI, so no need to send all users upfront.
        return view('operator.loan', compact('radio', 'areas'));
    }

    public function getUserByDni(Request $request)
    {
        $request->validate(['dni' => 'required|string|size:8']);
        $user = User::where('dni', $request->dni)->first();
        
        if ($user) {
            return response()->json([
                'success' => true,
                'data' => [
                    'nombres' => $user->nombres,
                    'apellidos' => $user->apellidos,
                    'celular' => $user->celular,
                    'cargo' => $user->cargo,
                ]
            ]);
        }
        
        return response()->json(['success' => false]);
    }

    public function storeLoan(Request $request)
    {
        $request->validate([
            'radio_id' => 'required|exists:radios,id',
            'area_destino_id' => 'required|exists:areas,id',
            'dni' => 'required|string|size:8',
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'celular' => 'nullable|string|max:255',
            'cargo' => 'nullable|string|max:255'
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            $radio = Radio::findOrFail($request->radio_id);
            
            // Find or create the user by DNI
            $user = User::firstOrCreate(
                ['dni' => $request->dni],
                [
                    'nombres' => $request->nombres,
                    'apellidos' => $request->apellidos,
                    'celular' => $request->celular,
                    'cargo' => $request->cargo,
                    'password' => \Illuminate\Support\Facades\Hash::make($request->dni), // default weak password to be changed later
                    'rol' => 'usuario'
                ]
            );
            
            // If it already existed, update non-DNI fields if they were filled
            if (!$user->wasRecentlyCreated) {
                $user->update([
                    'nombres' => $request->nombres,
                    'apellidos' => $request->apellidos,
                    'celular' => $request->celular,
                    'cargo' => $request->cargo
                ]);
            }
            
            $movimiento = Movimiento::create([
                'radio_id' => $radio->id,
                'usuario_origen_id' => $radio->responsable_actual_id,
                'usuario_destino_id' => $user->id,
                'area_destino_id' => $request->area_destino_id,
                'tipo_movimiento' => 'prestamo',
                'fecha_movimiento' => now(),
                'operador_id' => auth()->id(),
            ]);

            $nro_acta = 'ACTA-' . str_pad($movimiento->id, 5, '0', STR_PAD_LEFT);
            Documento::create([
                'movimiento_id' => $movimiento->id,
                'tipo_documento' => 'acta',
                'nro_documento' => $nro_acta,
            ]);

            $areaDestino = Area::find($request->area_destino_id);
            // "Oficinas Internas (dentro de la sede): Acta de Entrega + Guía de Desplazamiento."
            if ($areaDestino->es_interna) {
                $nro_guia = 'GUIA-' . str_pad($movimiento->id, 5, '0', STR_PAD_LEFT);
                Documento::create([
                    'movimiento_id' => $movimiento->id,
                    'tipo_documento' => 'guia',
                    'nro_documento' => $nro_guia,
                ]);
            }

            return redirect()->route('operator.loan.documents', $radio->id)
                             ->with('success', 'Préstamo iniciado. Descarga los PDFs, hazlos firmar y sube el Acta escaneada para finalizar.');
        });
    }

    public function downloadActa($movimiento_id)
    {
        $movimiento = Movimiento::with(['radio.area', 'origen', 'destino', 'areaDestino'])->findOrFail($movimiento_id);
        $qrUrl = route('public.qr', $movimiento->radio_id);
        $qrCode = base64_encode(QrCode::format('svg')->size(150)->generate($qrUrl));
        
        $pdf = Pdf::loadView('pdfs.acta', compact('movimiento', 'qrCode'));
        return $pdf->download('Acta_Entrega_' . $movimiento->id . '.pdf');
    }

    public function downloadGuia($movimiento_id)
    {
        $movimiento = Movimiento::with(['radio.area', 'origen', 'destino', 'areaDestino'])->findOrFail($movimiento_id);
        
        $pdf = Pdf::loadView('pdfs.guia', compact('movimiento'));
        return $pdf->download('Guia_Desplazamiento_' . $movimiento->id . '.pdf');
    }

    public function manageDocuments($radio_id)
    {
        $radio = Radio::with('area', 'responsable')->findOrFail($radio_id);
        
        // Find the active loan for this radio
        $movimientoActivo = Movimiento::with('documentos')->where('radio_id', $radio->id)
                                ->where('tipo_movimiento', 'prestamo')
                                ->latest('id')
                                ->first();

        return view('operator.close-loan', compact('radio', 'movimientoActivo'));
    }

    public function uploadDocument(Request $request, $radio_id)
    {
        $request->validate([
            'pdf_escaneado' => 'required|mimes:pdf|max:10240',
            'movimiento_id' => 'required|exists:movimientos,id',
            'tipo_documento' => 'required|in:acta,guia'
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($request, $radio_id) {
            $movimiento = Movimiento::findOrFail($request->movimiento_id);
            $radio = Radio::findOrFail($radio_id);

            $path = $request->file('pdf_escaneado')->store('documentos_firmados', 'public');

            // Find existing document record or create a new one if it didn't exist for some reason
            $documento = Documento::firstOrCreate(
                ['movimiento_id' => $movimiento->id, 'tipo_documento' => $request->tipo_documento],
                ['nro_documento' => strtoupper($request->tipo_documento) . '-' . str_pad($movimiento->id, 5, '0', STR_PAD_LEFT)]
            );
            
            $documento->update(['ruta_pdf_escaneado' => $path]);

            // Finalize Radio assignment only if it's an acta and is not already assigned
            if ($request->tipo_documento === 'acta' && $radio->responsable_actual_id != $movimiento->usuario_destino_id) {
                $radio->update([
                    'responsable_actual_id' => $movimiento->usuario_destino_id,
                    'area_actual_id' => $movimiento->area_destino_id,
                ]);
            }

            return back()->with('success', 'Documento (' . strtoupper($request->tipo_documento) . ') subido/actualizado exitosamente.');
        });
    }
}
