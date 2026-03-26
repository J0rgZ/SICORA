@extends('layouts.app')

@section('title', 'Panel Operador')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Panel de Operador</h2>
            <p class="text-sm text-gray-500 font-medium mt-1">Búsqueda rápida y gestión de préstamos de radios</p>
        </div>
        <div>
            <a href="{{ route('operator.massive.prestamo') }}" class="px-5 py-2.5 bg-gray-900 text-white font-bold text-sm rounded-xl shadow-md hover:bg-black transition-all flex items-center">
                <i class="ph-bold ph-stack mr-2 text-lg"></i> Nuevo Préstamo Masivo
            </a>
        </div>
    </div>

    <!-- Search Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 overflow-hidden relative">
        <!-- Decoration -->
        <div class="absolute -right-16 -top-16 w-48 h-48 bg-gore-red opacity-[0.03] rounded-full blur-3xl pointer-events-none"></div>
        
        <form action="{{ route('operator.search') }}" method="POST" class="relative z-10 w-full max-w-3xl">
            @csrf
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1 group">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="ph ph-magnifying-glass text-gray-400 group-focus-within:text-gore-red transition-colors text-xl"></i>
                    </div>
                    <input type="text" name="query" value="{{ $query ?? '' }}" class="block w-full pl-12 pr-4 py-3.5 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all shadow-inner" placeholder="Buscar por Nro de Serie o Código Patrimonial..." required>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-6 py-3.5 bg-gore-red text-white text-sm font-bold rounded-xl shadow-md hover:bg-[#8A202F] transition-all focus:ring-2 focus:ring-offset-2 focus:ring-gore-red flex items-center justify-center">
                        <i class="ph ph-magnifying-glass mr-2 text-lg"></i> Buscar
                    </button>
                    @if(isset($query))
                        <a href="{{ route('operator.dashboard') }}" class="px-5 py-3.5 bg-white text-gray-600 border border-gray-200 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-all flex items-center justify-center shadow-sm">
                            Limpiar
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Results/List Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-white">
            <h3 class="text-lg font-semibold text-gray-800">Resultados de Inventario</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                        <th class="px-6 py-4">Nro Serie / Cod</th>
                        <th class="px-6 py-4">Modelo</th>
                        <th class="px-6 py-4">Ubicación Actual</th>
                        <th class="px-6 py-4">Responsable</th>
                        <th class="px-6 py-4 text-center">Estado</th>
                        <th class="px-6 py-4 text-right">Acciones Operativas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($radios as $radio)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <p class="text-gray-900 font-bold font-mono">{{ $radio->nro_serie }}</p>
                            <p class="text-gray-500 text-xs mt-0.5">{{ $radio->cod_patrimonial ?? 'Sin Código' }}</p>
                        </td>
                        <td class="px-6 py-4 text-gray-800 font-medium">{{ $radio->modelo }}</td>
                        <td class="px-6 py-4">
                            @if($radio->area)
                                <p class="text-gray-900">{{ $radio->area->nombre }}</p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $radio->area->es_interna ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-orange-50 text-orange-700 border border-orange-200' }} mt-1">
                                    {{ $radio->area->es_interna ? 'Interna' : 'Externa' }}
                                </span>
                            @else
                                <span class="text-gray-400 italic">No asignada</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600">
                            {{ $radio->responsable ? $radio->responsable->nombres . ' ' . $radio->responsable->apellidos : 'Sin Asignar' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $statusClass = match($radio->estado_operativo) {
                                    'Operativo' => 'bg-green-50 text-green-700 border-green-200',
                                    'Regular' => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                                    default => 'bg-red-50 text-red-700 border-red-200',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $statusClass }}">
                                {{ $radio->estado_operativo }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @php
                                $hasActiveLoan = $radio->movimientos()
                                    ->where('tipo_movimiento', 'prestamo')
                                    ->latest('id')
                                    ->first();
                                
                                $faltaGuia = false;
                                if ($hasActiveLoan) {
                                    $docs = $hasActiveLoan->documentos()->pluck('tipo_documento')->toArray();
                                    
                                    if ($hasActiveLoan->transaccion_id) {
                                        $docs = $hasActiveLoan->transaccion->documentos()->pluck('tipo_documento')->toArray();
                                    }
                                    
                                    $faltaGuia = in_array('acta', $docs) && !in_array('guia', $docs);
                                }
                            @endphp

                            <div class="flex items-center justify-end gap-2">
                                @if($radio->ubicacion_fisica === 'EN_PATRIMONIO')
                                    <span class="inline-flex items-center px-3 py-1.5 bg-gray-100 border border-gray-200 text-sm font-medium rounded-lg text-gray-400 cursor-not-allowed shadow-sm" title="Radio en Patrimonio">
                                        <i class="ph ph-lock mr-1.5 text-lg"></i> Prestar
                                    </span>
                                @else
                                    <a href="{{ route('operator.loan.create', $radio->id) }}" class="inline-flex items-center px-3 py-1.5 bg-white border border-gore-red text-sm font-medium rounded-lg text-gore-red hover:bg-gore-red hover:text-white transition-all shadow-sm" title="Iniciar Préstamo">
                                        <i class="ph ph-handshake mr-1.5 text-lg"></i> Prestar
                                    </a>
                                @endif
                                
                                @if($faltaGuia)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase overflow-hidden bg-yellow-100 text-yellow-800 border border-yellow-300 shadow-sm" title="Acta generada, falta Guía regularizadora">
                                        <i class="ph-fill ph-warning mr-1"></i> Falta Guía
                                    </span>
                                @endif
                                
                                @if($hasActiveLoan)
                                <a href="{{ route('operator.loan.documents', $radio->id) }}" class="inline-flex items-center px-3 py-1.5 bg-yellow-50 border border-yellow-200 text-sm font-medium rounded-lg text-yellow-700 hover:bg-yellow-100 transition-all shadow-sm" title="Subir Acta o Gestionar Documentos">
                                    <i class="ph ph-files mr-1.5 text-lg"></i> Cerrar/Docs
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-50 mb-4 border border-gray-100">
                                <i class="ph ph-magnifying-glass text-4xl text-gray-300"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900">
                                @if(isset($query))
                                    No se encontraron resultados para "{{ $query }}"
                                @else
                                    No hay radios registradas actualmente
                                @endif
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">Busca por número de serie para iniciar un préstamo o gestionar documentos.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
