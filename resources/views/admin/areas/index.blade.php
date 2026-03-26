@extends('layouts.app')

@section('title', 'Gestión de Áreas')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center">
                <i class="ph-fill ph-buildings text-gore-red mr-3 text-3xl"></i> Gestión de Áreas
            </h2>
            <p class="text-sm text-gray-500 font-medium mt-1 ml-10">Administración de oficinas y gerencias institucionales (Internas / Externas)</p>
        </div>
        <div class="mt-4 sm:mt-0 flex flex-wrap gap-2">
            <a href="{{ route('admin.areas.export') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-sm font-bold rounded-lg text-white hover:bg-gray-700 transition-all shadow-md hover:-translate-y-0.5">
                <i class="ph-bold ph-download-simple mr-2 text-lg"></i> Exportar
            </a>
            <button type="button" onclick="document.getElementById('importModal').classList.remove('hidden')" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-sm font-bold rounded-lg text-white hover:bg-indigo-700 transition-all shadow-md hover:-translate-y-0.5">
                <i class="ph-bold ph-upload-simple mr-2 text-lg"></i> Importar
            </button>
            <a href="{{ route('admin.areas.create') }}" class="inline-flex items-center px-4 py-2 bg-gore-red text-sm font-bold rounded-lg text-white hover:bg-[#8A202F] transition-all shadow-md hover:-translate-y-0.5">
                <i class="ph-bold ph-plus-circle mr-2 text-lg"></i> Nueva Área
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl flex items-start animate-fade-in">
            <i class="ph-fill ph-check-circle text-green-500 text-xl mr-3"></i>
            <div>
                <h4 class="text-sm font-bold text-green-800">Acción Completada</h4>
                <p class="text-xs text-green-700 mt-0.5 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif
    
    @if(session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl flex items-start animate-fade-in">
            <i class="ph-fill ph-warning-circle text-red-500 text-xl mr-3"></i>
            <div>
                <h4 class="text-sm font-bold text-red-800">Error</h4>
                <p class="text-xs text-red-700 mt-0.5 font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Toolbar / Search -->
    <div class="bg-white rounded-t-2xl shadow-sm border border-gray-200 border-b-0 p-4">
        <form action="{{ route('admin.areas.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="ph ph-magnifying-glass text-gray-400 text-lg"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por denominación de área..." class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent text-sm transition-colors">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex justify-center items-center px-6 py-2.5 border border-gray-200 rounded-xl shadow-sm text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-colors">
                    Buscar
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.areas.index') }}" class="inline-flex justify-center items-center px-4 py-2.5 border border-red-200 rounded-xl text-sm font-bold text-red-600 bg-red-50 hover:bg-red-100 transition-colors" title="Limpiar búsqueda">
                        <i class="ph-bold ph-x"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-b-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase tracking-wider text-gray-500 font-bold">
                        <th class="px-6 py-4 border-r border-gray-100 last:border-0">Nombre de la Dependencia</th>
                        <th class="px-6 py-4 border-r border-gray-100 last:border-0 w-36">Tipo Lógico</th>
                        <th class="px-6 py-4 border-r border-gray-100 last:border-0 w-48">Contacto</th>
                        <th class="px-6 py-4 border-r border-gray-100 last:border-0 w-52">Documentación Automática</th>
                        <th class="px-6 py-4 border-r border-gray-100 last:border-0 w-24 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse ($areas as $area)
                    <tr class="hover:bg-red-50/30 transition-colors group">
                        <td class="px-6 py-4 text-gray-900 font-bold">
                            {{ $area->nombre }}
                        </td>
                        <td class="px-6 py-4">
                            @if($area->es_interna)
                                <span class="inline-flex items-center px-2.5 py-1 rounded text-[11px] font-bold tracking-widest uppercase bg-indigo-50 border border-indigo-200 text-indigo-700">
                                    <i class="ph-fill ph-building mr-1"></i> INTERNA
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded text-[11px] font-bold tracking-widest uppercase bg-orange-50 border border-orange-200 text-orange-700">
                                    <i class="ph-fill ph-globe-hemisphere-west mr-1"></i> EXTERNA
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-1 text-[11px] text-gray-600 font-medium">
                                @if($area->telefono)
                                    <div><i class="ph-fill ph-phone text-gray-400 mr-1"></i> {{ $area->telefono }}</div>
                                @endif
                                @if($area->anexo_jefe)
                                    <div><i class="ph-fill ph-phone-call text-gray-400 mr-1"></i> Jefe: {{ $area->anexo_jefe }}</div>
                                @endif
                                @if($area->anexo_secretaria)
                                    <div><i class="ph-fill ph-phone-call text-gray-400 mr-1"></i> Sec.: {{ $area->anexo_secretaria }}</div>
                                @endif
                                @if(empty($area->telefono) && empty($area->anexo_jefe) && empty($area->anexo_secretaria))
                                    <span class="text-gray-400 italic">No registrado</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-1.5">
                                <span class="inline-flex items-center text-[11px] font-semibold text-gray-600 border border-gray-200 bg-white rounded px-2 py-0.5">
                                    <i class="ph-fill ph-file-pdf text-red-500 mr-1.5 text-sm"></i> Acta
                                </span>
                                @if($area->es_interna)
                                    <span class="inline-flex items-center text-[11px] font-semibold text-gray-600 border border-gray-200 bg-white rounded px-2 py-0.5">
                                        <i class="ph-fill ph-file-text text-amber-500 mr-1.5 text-sm"></i> Guía Desplaz.
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('admin.areas.edit', $area) }}" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors border border-transparent hover:border-blue-200" title="Editar">
                                    <i class="ph-bold ph-pencil-simple text-lg"></i>
                                </a>
                                <form action="{{ route('admin.areas.destroy', $area) }}" method="POST" class="inline" onsubmit="return confirm('¿Confirma la eliminación de esta área? Tenga en cuenta que no funcionará si existen equipos con este ID asignado.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors border border-transparent hover:border-red-200" title="Eliminar del sistema">
                                        <i class="ph-bold ph-trash text-lg"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4 border border-gray-200">
                                <i class="ph-bold ph-buildings text-3xl text-gray-400"></i>
                            </div>
                            <h3 class="text-sm font-bold text-gray-900">No se encontraron áreas registradas</h3>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($areas->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex items-center justify-between">
            {{ $areas->links('vendor.pagination.tailwind') }}
        </div>
        @endif
    </div>
</div>

<!-- Import Modal -->
<div id="importModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity" onclick="document.getElementById('importModal').classList.add('hidden')"></div>
    
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <!-- Modal panel -->
            <div class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                <!-- Close button top right -->
                <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors focus:outline-none">
                    <i class="ph-bold ph-x text-xl"></i>
                </button>
                
                <div class="p-6">
                    <div class="sm:flex sm:items-start">
                        <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto sm:mx-0 bg-indigo-50 text-indigo-600 rounded-full">
                            <i class="ph-fill ph-file-csv text-2xl"></i>
                        </div>
                        <div class="mt-4 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                            <h3 class="text-lg font-bold text-gray-900" id="modal-title">
                                Importar Áreas
                            </h3>
                            <div class="mt-2 text-sm text-gray-500">
                                <p>Sube un archivo Excel (<span class="font-medium text-gray-800">.xlsx</span>) o CSV con las cabeceras requeridas en la primera fila.</p>
                            </div>
                        </div>
                    </div>
                    
                    <form action="{{ route('admin.areas.import') }}" method="POST" enctype="multipart/form-data" class="mt-6" onsubmit="showImportLoading()">
                        @csrf
                        <div class="mb-5">
                            <label class="block mb-2 text-sm font-bold text-gray-800" for="file_input">Subir archivo</label>
                            <input type="file" id="file_input" name="file" accept=".xlsx, .csv, .txt, .xls" required 
                                   class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 p-2
                                          file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                            @error('file')
                                <p class="mt-2 text-sm text-red-600 font-bold bg-red-50 p-2 rounded">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div id="importButtons" class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 mt-5">
                            <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')" class="w-full sm:w-auto px-5 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg text-sm font-bold hover:bg-gray-50 transition-colors focus:outline-none">
                                Cancelar
                            </button>
                            <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-indigo-600 text-white rounded-lg text-sm font-bold hover:bg-indigo-700 transition-colors shadow-sm focus:outline-none">
                                Confirmar e Importar
                            </button>
                        </div>
                        
                        <!-- Loading State -->
                        <div id="importLoading" class="hidden flex-col items-center justify-center py-4 mt-2">
                            <svg class="animate-spin h-8 w-8 text-indigo-600 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm font-bold text-gray-700">Procesando archivo... por favor espere.</span>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showImportLoading() {
        // Ocultar botones
        document.getElementById('importButtons').classList.add('hidden');
        document.getElementById('importButtons').classList.remove('flex');
        
        // Mostrar animación de carga
        let loading = document.getElementById('importLoading');
        loading.classList.remove('hidden');
        loading.classList.add('flex');
    }
</script>
@endsection
