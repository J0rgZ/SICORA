@extends('layouts.app')

@section('title', 'Documentos de Radio')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center">
                <i class="ph-fill ph-clock-counter-clockwise text-gore-red mr-3 text-3xl"></i> Historial y Documentos
            </h2>
            <div class="mt-2 flex items-center text-sm font-medium">
                <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded mr-3 border border-gray-200">Serie y Marca</span>
                <strong class="text-gray-900 font-mono text-base mr-2">{{ $radio->nro_serie }}</strong>
                <span class="text-gray-500">| {{ $radio->marca }} {{ $radio->modelo }}</span>
            </div>
        </div>
        <a href="{{ route('admin.inventory') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50 transition-colors shadow-sm">
            <i class="ph ph-arrow-left mr-2"></i> P. de Control Integral
        </a>
    </div>

    <!-- Timeline / History -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                        <th class="px-6 py-4">F. Movimiento</th>
                        <th class="px-6 py-4">Tipo Movimiento</th>
                        <th class="px-6 py-4">Usuario Origen</th>
                        <th class="px-6 py-4">Usuario/Área Destino</th>
                        <th class="px-6 py-4 text-right">Soporte Documentario</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($radio->movimientos as $mov)
                    <tr class="hover:bg-gray-50 transition-colors group">
                        <td class="px-6 py-4 text-gray-900 font-medium">
                            {{ $mov->fecha_movimiento->format('d/m/Y') }}
                            <span class="text-gray-400 text-xs block font-mono mt-0.5">{{ $mov->fecha_movimiento->format('H:i') }}</span>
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
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold tracking-widest uppercase border {{ $badgeClass }}">
                                {{ $mov->tipo_movimiento }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($mov->origen)
                                <div class="flex items-center">
                                    <div class="w-6 h-6 rounded-full bg-gray-200 text-gray-600 flex items-center justify-center text-[10px] font-bold mr-2">{{ substr($mov->origen->nombres, 0, 1) }}</div>
                                    <span class="text-gray-600 font-medium">{{ $mov->origen->nombres }} {{ $mov->origen->apellidos }}</span>
                                </div>
                            @else
                                <span class="inline-flex items-center text-gray-500 italic"><i class="ph-fill ph-warehouse mr-1 text-gray-400"></i> Almacén Central</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-gray-900 font-bold flex items-center mb-0.5">
                                <div class="w-6 h-6 rounded-full bg-gore-red text-white flex items-center justify-center text-[10px] font-bold mr-2">{{ substr($mov->destino->nombres, 0, 1) }}</div>
                                {{ $mov->destino->nombres }} {{ $mov->destino->apellidos }}
                            </div>
                            <span class="text-xs font-medium px-2 py-0.5 rounded bg-gray-100 text-gray-600 ml-8 border border-gray-200">{{ $mov->areaDestino->nombre }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($mov->documentos && $mov->documentos->count() > 0)
                                <div class="flex flex-col gap-2 items-end">
                                    @foreach($mov->documentos as $doc)
                                        @if($doc->ruta_pdf_escaneado)
                                            <a href="{{ Storage::url($doc->ruta_pdf_escaneado) }}" target="_blank" class="inline-flex items-center px-3 py-1 bg-white border border-gore-red text-xs font-bold rounded-lg text-gore-red hover:bg-gore-red hover:text-white transition-colors shadow-sm w-max" title="Ver {{ strtoupper($doc->tipo_documento) }} Firmado">
                                                <i class="ph-fill ph-file-pdf mr-1.5 text-base"></i> {{ strtoupper($doc->tipo_documento) }}
                                            </a>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 bg-gray-50 border border-gray-200 text-xs font-semibold rounded-lg text-gray-400 w-max cursor-not-allowed">
                                                <i class="ph-fill ph-hourglass-high mr-1.5 opacity-50"></i> {{ $doc->tipo_documento }} (P)
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-400 text-xs italic flex justify-end">No docs</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gray-50 mb-4 border border-gray-100">
                                <i class="ph ph-clock-counter-clockwise text-4xl text-gray-300"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900">Historial Vacío</h3>
                            <p class="text-sm text-gray-500 mt-1">El equipo no cuenta con movimientos registrados en su ciclo de vida.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
