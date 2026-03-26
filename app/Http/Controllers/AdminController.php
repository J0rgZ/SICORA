<?php

namespace App\Http\Controllers;

use App\Exports\RadiosExport;
use App\Imports\RadiosImport;
use App\Models\Area;
use App\Models\Documento;
use App\Models\Movimiento;
use App\Models\Radio;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    public function inventory()
    {
        $totalRadios = Radio::count();
        $operativos = Radio::where('estado_operativo', 'Operativo')->count();
        // Simplified enPrestamo assumption: radios that are Operativo but currently assigned to users not in internal areas...
        $malogrados = Radio::whereIn('estado_operativo', ['Mantenimiento', 'Baja', 'Malo', 'Regular'])->count();
        $enPrestamo = Movimiento::where('tipo_movimiento', 'prestamo')->count(); // Simplified for metric display

        $radios = Radio::with(['area', 'responsable'])->latest()->paginate(20);
        return view('admin.handys.index', compact('radios', 'totalRadios', 'operativos', 'enPrestamo', 'malogrados'));
    }

    public function createRadio()
    {
        $otiArea = Area::where('es_interna', true)->first(); // OTI is the first internal area
        $areas = Area::all();
        $users = User::all();
        return view('admin.handys.form', compact('areas', 'users', 'otiArea'));
    }

    public function storeRadio(Request $request)
    {
        $request->validate([
            'nro_serie'            => 'required|string|unique:radios,nro_serie',
            'cod_patrimonial'      => 'nullable|string',
            'marca'                => 'required|string',
            'modelo'               => 'required|string',
            'estado_operativo'     => 'required|string',
            'proyecto_origen'      => 'nullable|string|max:255',
            'area_actual_id'       => 'required|exists:areas,id',
            'responsable_actual_id'=> 'nullable|exists:users,id',
            'guia_pdf'             => 'nullable|mimes:pdf|max:10240'
        ]);

        return \Illuminate\Support\Facades\DB::transaction(function () use ($request) {
            $radio = Radio::create([
                'nro_serie'             => $request->nro_serie,
                'cod_patrimonial'       => $request->cod_patrimonial,
                'marca'                 => $request->marca,
                'modelo'                => $request->modelo,
                'estado_operativo'      => $request->estado_operativo,
                'proyecto_origen'       => $request->proyecto_origen,
                'area_actual_id'        => $request->area_actual_id,
                'responsable_actual_id' => $request->responsable_actual_id,
                'estado_control'        => 'En OTI',  // Always starts at OTI
                'inc_bateria'           => $request->boolean('inc_bateria', true),
                'inc_antena'            => $request->boolean('inc_antena', true),
                'inc_cargador'          => $request->boolean('inc_cargador', true),
                'inc_power_supply'      => $request->boolean('inc_power_supply', true),
                'inc_belt_clip'         => $request->boolean('inc_belt_clip', true),
            ]);

            // Si se subió una guía, registrar el movimiento inicial
            if ($request->hasFile('guia_pdf')) {
                $path = $request->file('guia_pdf')->store('guias_iniciales', 'public');
                
                $movimiento = Movimiento::create([
                    'radio_id'           => $radio->id,
                    'usuario_origen_id'  => null,
                    'usuario_destino_id' => $request->responsable_actual_id ?? auth()->id(),
                    'area_destino_id'    => $request->area_actual_id,
                    'tipo_movimiento'    => 'prestamo',
                    'fecha_movimiento'   => now(),
                    'operador_id'        => auth()->id(),
                ]);

                Documento::create([
                    'movimiento_id'      => $movimiento->id,
                    'tipo_documento'     => 'guia',
                    'nro_documento'      => 'GUIA-INICIAL-' . str_pad($radio->id, 5, '0', STR_PAD_LEFT),
                    'ruta_pdf_escaneado' => $path
                ]);
            }

            return redirect()->route('admin.inventory')->with('success', 'Equipo de radio registrado correctamente.');
        });
    }

    public function showRadioDocuments($id)
    {
        $radio = Radio::with([
            'area', 
            'responsable', 
            'movimientos' => function($q) {
                $q->latest('fecha_movimiento');
            }, 
            'movimientos.origen', 
            'movimientos.destino', 
            'movimientos.areaDestino',
            'movimientos.operador',
            'movimientos.documentos'
        ])->findOrFail($id);

        return view('admin.handys.documents', compact('radio'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new RadiosImport, $request->file('file'));
            return back()->with('success', 'Inventario importado correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al importar archivo: ' . $e->getMessage());
        }
    }

    public function export()
    {
        return Excel::download(new RadiosExport, 'inventario_radios_' . date('Ymd_His') . '.xlsx');
    }
}
