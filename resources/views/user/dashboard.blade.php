@extends('layouts.app')

@section('title', 'Mi Panel')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center">
                <i class="ph-fill ph-user-circle-gear text-gore-red mr-3 text-3xl"></i> Panel de Usuario
            </h2>
            <p class="text-sm text-gray-500 font-medium mt-1 ml-10">
                Bienvenido, <strong class="text-gray-900">{{ auth()->user()->nombres }} {{ auth()->user()->apellidos }}</strong>
            </p>
        </div>
    </div>

    <!-- Seccion: Equipos Asignados -->
    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center"><i class="ph-fill ph-broadcast text-blue-600 mr-2 text-xl"></i> Tus Equipos Asignados</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        @forelse($radiosAsignadas as $radio)
        <div class="bg-white rounded-2xl shadow-sm border border-blue-100 p-6 relative overflow-hidden group hover:shadow-md transition-shadow">
            <!-- Glass/Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-white to-blue-50/50 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
            
            <div class="absolute top-4 right-4">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-green-100 text-green-800 border-green-200">
                    <i class="ph-fill ph-check-circle mr-1"></i> Asignado
                </span>
            </div>
            
            <div class="flex items-start mb-5 relative z-10">
                <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center mr-4 shadow-inner">
                    <i class="ph-fill ph-radio text-2xl"></i>
                </div>
                <div>
                    <h4 class="text-lg font-bold text-gray-900 leading-tight">{{ $radio->marca }}</h4>
                    <span class="text-sm text-gray-500 font-medium">{{ $radio->modelo }}</span>
                </div>
            </div>
            
            <div class="space-y-3 pt-4 border-t border-gray-100 relative z-10">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500 font-semibold">N° Serie:</span>
                    <span class="text-gray-900 font-mono font-bold">{{ $radio->nro_serie }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500 font-semibold">Cód Patrimonial:</span>
                    <span class="text-gray-900">{{ $radio->cod_patrimonial ?? 'S/C' }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500 font-semibold">Estado Física:</span>
                    <span class="bg-gray-100 text-gray-700 px-2 py-0.5 rounded text-xs font-bold border border-gray-200">{{ $radio->estado_operativo }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white rounded-2xl border border-dashed border-gray-300 p-12 text-center shadow-sm">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 text-gray-400 mb-4 border border-gray-200">
                <i class="ph-bold ph-tray text-2xl"></i>
            </div>
            <h4 class="text-gray-900 font-bold text-lg">No tienes equipos asignados</h4>
            <p class="text-gray-500 text-sm mt-1 max-w-sm mx-auto">Actualmente no hay ninguna radio de comunicación bajo tu custodia oficial ni documentos pendientes.</p>
        </div>
        @endforelse
    </div>

    <!-- Seccion: Historial -->
    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center"><i class="ph-fill ph-clock-counter-clockwise text-gore-red mr-2 text-xl"></i> Historial de tus Movimientos</h3>
    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wider text-gray-500 font-bold">
                        <th class="px-6 py-4">Fecha/Hora</th>
                        <th class="px-6 py-4">Equipo y Serie</th>
                        <th class="px-6 py-4">Proceso</th>
                        <th class="px-6 py-4">Flujo (Origen → Destino)</th>
                        <th class="px-6 py-4 text-right">Archivos</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($movimientos as $mov)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <span class="text-gray-900 font-medium">{{ $mov->fecha_movimiento->format('d/m/Y') }}</span>
                            <span class="text-gray-400 text-xs block font-mono">{{ $mov->fecha_movimiento->format('H:i') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-gray-900 font-bold block">{{ $mov->radio->marca }} {{ $mov->radio->modelo }}</span>
                            <span class="text-gray-500 text-xs font-mono">S: {{ $mov->radio->nro_serie }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $badgeClass = match($mov->tipo_movimiento) {
                                    'prestamo' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    'devolucion' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'guia' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-gray-50 text-gray-700 border-gray-200'
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-bold tracking-widest uppercase border {{ $badgeClass }}">
                                {{ $mov->tipo_movimiento }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center text-xs space-x-2">
                                <span class="text-gray-500">{{ $mov->origen ? explode(' ', $mov->origen->nombres)[0] : 'Almacén' }}</span>
                                <i class="ph-bold ph-arrow-right text-gray-300"></i>
                                <span class="font-bold {{ $mov->usuario_destino_id === auth()->id() ? 'text-blue-600' : 'text-gray-900' }}">
                                    {{ explode(' ', $mov->destino->nombres)[0] }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($mov->documentos && $mov->documentos->count() > 0)
                                <div class="flex flex-col gap-1.5 items-end">
                                    @foreach($mov->documentos as $doc)
                                        @if($doc->ruta_pdf_escaneado)
                                            <a href="{{ Storage::url($doc->ruta_pdf_escaneado) }}" target="_blank" class="inline-flex items-center px-2 py-1 bg-white border border-gray-200 rounded text-[10px] font-bold text-gray-700 hover:text-gore-red hover:border-gore-red transition-colors shadow-sm w-max" title="Descargar {{ strtoupper($doc->tipo_documento) }}">
                                                <i class="ph-fill ph-download-simple mr-1 text-sm"></i> {{ strtoupper($doc->tipo_documento) }}
                                            </a>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 bg-gray-50 border border-gray-200 rounded text-[10px] font-semibold text-gray-400 w-max cursor-not-allowed">
                                                <i class="ph-bold ph-hourglass-high mr-1"></i> {{ substr($doc->tipo_documento, 0, 4) }}.(P)
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 text-xs italic flex justify-end">N/A</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <p class="text-gray-500 text-sm">No existen movimientos históricos de transferencias a tu nombre.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($movimientos->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex items-center justify-between">
            {{ $movimientos->links('vendor.pagination.tailwind') }}
        </div>
        @endif
    </div>
</div>
@endsection
