<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AreasExport;
use App\Imports\AreasImport;
use Illuminate\Validation\Rule;

class AreaController extends Controller
{
    public function index(Request $request)
    {
        $query = Area::query();
        
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('nombre', 'like', "%{$search}%");
        }
        
        $areas = $query->latest()->paginate(15);
        return view('admin.areas.index', compact('areas'));
    }

    public function create()
    {
        return view('admin.areas.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:areas,nombre',
            'es_interna' => 'required|boolean',
            'telefono' => 'nullable|string|max:50',
            'anexo_jefe' => 'nullable|string|max:15',
            'anexo_secretaria' => 'nullable|string|max:15',
        ]);

        $data = $request->only(['nombre', 'es_interna', 'telefono', 'anexo_jefe', 'anexo_secretaria']);

        if ($data['es_interna']) {
            if (!empty($data['telefono'])) {
                Area::where('es_interna', true)->update(['telefono' => $data['telefono']]);
            } else {
                $firstInternal = Area::where('es_interna', true)->whereNotNull('telefono')->first();
                if ($firstInternal) {
                    $data['telefono'] = $firstInternal->telefono;
                }
            }
        }

        Area::create($data);

        return redirect()->route('admin.areas.index')->with('success', 'Área creada satisfactoriamente.');
    }

    public function edit(Area $area)
    {
        return view('admin.areas.form', compact('area'));
    }

    public function update(Request $request, Area $area)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255', Rule::unique('areas')->ignore($area->id)],
            'es_interna' => 'required|boolean',
            'telefono' => 'nullable|string|max:50',
            'anexo_jefe' => 'nullable|string|max:15',
            'anexo_secretaria' => 'nullable|string|max:15',
        ]);

        $data = $request->only(['nombre', 'es_interna', 'telefono', 'anexo_jefe', 'anexo_secretaria']);

        if ($data['es_interna']) {
            if (!empty($data['telefono'])) {
                Area::where('es_interna', true)->update(['telefono' => $data['telefono']]);
            } else {
                $firstInternal = Area::where('es_interna', true)->whereNotNull('telefono')->where('id', '!=', $area->id)->first();
                if ($firstInternal) {
                    $data['telefono'] = $firstInternal->telefono;
                }
            }
        }

        $area->update($data);

        return redirect()->route('admin.areas.index')->with('success', 'Área actualizada satisfactoriamente.');
    }

    public function destroy(Area $area)
    {
        // Verificar si hay radios asociadas a esta área (lógica simplificada)
        // En un caso real, deberías revisar la tabla de movimientos/radios
        if ($area->radios()->count() > 0) {
            return redirect()->route('admin.areas.index')->with('error', 'No puedes eliminar un área que tiene equipos de radio asignados.');
        }

        $area->delete();
        return redirect()->route('admin.areas.index')->with('success', 'Área eliminada correctamente.');
    }

    public function export()
    {
        return Excel::download(new AreasExport, 'areas.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls'
        ]);

        Excel::import(new AreasImport, $request->file('file'));

        return redirect()->route('admin.areas.index')->with('success', 'Áreas importadas correctamente.');
    }
}
