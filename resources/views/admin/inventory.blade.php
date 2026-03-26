@extends('layouts.app')

@section('title', 'Gestión de Inventario')

@section('content')
<div class="flex flex-col gap-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Gestión de Inventario</h2>
            <p class="text-sm text-gray-500 font-medium mt-1">Panel de Administración Integral</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.export') }}" class="flex items-center px-4 py-2 bg-white border border-gray-200 text-gray-700 rounded-lg shadow-sm hover:bg-gray-50 transition-colors text-sm font-medium">
                <i class="ph ph-download-simple mr-2 text-lg"></i> Exportar
            </a>
            <button type="button" @click="$dispatch('open-modal', 'importModal')" class="flex items-center px-4 py-2 bg-white border border-green-200 text-green-700 rounded-lg shadow-sm hover:bg-green-50 transition-colors text-sm font-medium">
                <i class="ph ph-file-xls mr-2 text-lg"></i> Importar
            </button>
            <a href="{{ route('admin.inventory.create') }}" class="flex items-center px-4 py-2 bg-gore-red text-white rounded-lg shadow-sm hover:bg-[#8A202F] transition-colors text-sm font-medium">
                <i class="ph ph-plus-circle mr-2 text-lg"></i> Registrar Radio
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Radios</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $totalRadios ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-500">
                <i class="ph-fill ph-check-square-offset text-2xl"></i>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Operativos</p>
                <h3 class="text-3xl font-bold text-green-600">{{ $operativos ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-full bg-green-50 flex items-center justify-center text-green-500">
                <i class="ph-fill ph-cell-signal-full text-2xl"></i>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">En Préstamo</p>
                <h3 class="text-3xl font-bold text-blue-600">{{ $enPrestamo ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-500">
                <i class="ph-fill ph-handshake text-2xl"></i>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Malogrados/Mantenimiento</p>
                <h3 class="text-3xl font-bold text-red-600">{{ $malogrados ?? 0 }}</h3>
            </div>
            <div class="w-12 h-12 rounded-full bg-red-50 flex items-center justify-center text-gore-red">
                <i class="ph-fill ph-wrench text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                        <th class="px-6 py-4">Nro Serie</th>
                        <th class="px-6 py-4">Modelo / Marca</th>
                        <th class="px-6 py-4">Proyecto Origen</th>
                        <th class="px-6 py-4">Ubicación / Área</th>
                        <th class="px-6 py-4">Responsable</th>
                        <th class="px-6 py-4 text-center">Control</th>
                        <th class="px-6 py-4 text-center">Accesorios</th>
                        <th class="px-6 py-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($radios as $radio)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <p class="text-gray-900 font-bold font-mono text-sm">{{ $radio->nro_serie }}</p>
                            <p class="text-gray-400 text-xs">{{ $radio->cod_patrimonial ?? 'Sin cód.' }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-gray-900 font-medium">{{ $radio->modelo }}</p>
                            <p class="text-gray-500 text-xs">{{ $radio->marca }}</p>
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-sm">
                            {{ $radio->proyecto_origen ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            @if($radio->area)
                                <p class="text-gray-900 text-sm">{{ $radio->area->nombre }}</p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $radio->area->es_interna ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-orange-50 text-orange-700 border border-orange-200' }} mt-1">
                                    {{ $radio->area->es_interna ? 'Interna' : 'Externa' }}
                                </span>
                            @else
                                <span class="text-gray-400 italic">No asignada</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-600 text-sm">
                            {{ $radio->responsable ? $radio->responsable->nombres . ' ' . $radio->responsable->apellidos : 'Sin Asignar' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @php
                                $ctrlClass = match($radio->estado_control ?? 'En OTI') {
                                    'En OTI'        => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'Prestado'      => 'bg-yellow-50 text-yellow-700 border-yellow-200',
                                    'Asignado'      => 'bg-purple-50 text-purple-700 border-purple-200',
                                    'En Patrimonio' => 'bg-gray-100 text-gray-600 border-gray-300',
                                    default         => 'bg-gray-50 text-gray-600 border-gray-200',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold border {{ $ctrlClass }}">
                                {{ $radio->estado_control ?? 'En OTI' }}
                            </span>
                            @php
                                $opClass = match($radio->estado_operativo) {
                                    'Operativo' => 'text-green-600',
                                    'Regular'   => 'text-yellow-600',
                                    default     => 'text-red-600',
                                };
                            @endphp
                            <p class="text-xs {{ $opClass }} font-semibold mt-1">{{ $radio->estado_operativo }}</p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex flex-wrap items-center justify-center gap-1">
                                @foreach([
                                    ['field' => 'inc_bateria',      'label' => 'Bat', 'icon' => 'ph-battery-full'],
                                    ['field' => 'inc_antena',       'label' => 'Ant', 'icon' => 'ph-broadcast'],
                                    ['field' => 'inc_cargador',     'label' => 'Car', 'icon' => 'ph-plugs'],
                                    ['field' => 'inc_power_supply', 'label' => 'PS',  'icon' => 'ph-lightning'],
                                    ['field' => 'inc_belt_clip',    'label' => 'BC',  'icon' => 'ph-paperclip'],
                                ] as $acc)
                                <span title="{{ $acc['label'] }}" class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs {{ $radio->{$acc['field']} ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-400 opacity-60' }}">
                                    <i class="ph-fill {{ $acc['icon'] }} text-sm"></i>
                                </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.inventory.documents', $radio->id) }}" class="inline-flex items-center px-3 py-1.5 bg-white border border-gray-200 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50 transition-colors" title="Ver Historial">
                                <i class="ph ph-clock-counter-clockwise mr-1.5 text-lg"></i> Historial
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                                <i class="ph ph-archive text-3xl text-gray-400"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900">No hay radios registradas</h3>
                            <p class="text-sm text-gray-500 mt-1">Agrega una nueva radio o importa un archivo Excel.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($radios->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            {{ $radios->links('pagination::tailwind') }}
        </div>
        @endif
    </div>
</div>

<!-- Import Modal using Alpine.js logic to listen to events -->
<div x-data="{ open: false }" @open-modal.window="if ($event.detail === 'importModal') open = true" @keydown.escape.window="open = false" x-show="open" x-cloak class="relative z-50">
    <div x-show="open" x-transition.opacity class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity"></div>
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
            <div x-show="open" x-transition.scale @click.away="open = false" class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-gray-100">
                <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4 border-b border-gray-100">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="ph-fill ph-file-xls text-xl text-green-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left w-full">
                            <h3 class="text-lg font-semibold leading-6 text-gray-900">Importar Inventario</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">Sube un archivo Excel (.xlsx, .csv) con las columnas: <br><code class="bg-gray-100 px-1.5 py-0.5 rounded mt-2 inline-block font-mono text-xs text-gore-red">nro_serie, cod_patrimonial, marca, modelo, estado_operativo, area, es_interna</code></p>
                            </div>
                            
                            <form action="{{ route('admin.import') }}" method="POST" enctype="multipart/form-data" class="mt-4" id="importForm">
                                @csrf
                                <div class="mt-2 flex justify-center rounded-xl border border-dashed border-gray-300 px-6 py-10 hover:bg-gray-50 transition-colors">
                                    <div class="text-center">
                                        <i class="ph ph-upload-simple mx-auto h-12 w-12 text-gray-300 text-4xl"></i>
                                        <div class="mt-4 flex text-sm leading-6 text-gray-600 justify-center">
                                            <label for="file-upload" class="relative cursor-pointer rounded-md bg-transparent font-semibold text-gore-red focus-within:outline-none focus-within:ring-2 focus-within:ring-gore-red hover:underline">
                                                <span>Sube tu archivo</span>
                                                <input id="file-upload" name="file" type="file" class="sr-only" accept=".xlsx, .xls, .csv" required>
                                            </label>
                                        </div>
                                        <p class="text-xs leading-5 text-gray-500 mt-1">XLSX, XLS, CSV hasta 10MB</p>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
                    <button type="submit" form="importForm" class="inline-flex w-full justify-center rounded-lg bg-gore-red px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#8A202F] sm:ml-3 sm:w-auto transition-colors">Importar Ahora</button>
                    <button type="button" @click="open = false" class="mt-3 inline-flex w-full justify-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:mt-0 sm:w-auto transition-colors">Cancelar</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
