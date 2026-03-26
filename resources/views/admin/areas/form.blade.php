@extends('layouts.app')

@section('title', isset($area) ? 'Editar Área' : 'Nueva Área')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center">
                <i class="ph-fill {{ isset($area) ? 'ph-pencil-simple' : 'ph-plus-circle' }} text-gore-red mr-3 text-3xl"></i> 
                {{ isset($area) ? 'Editar Área y Gerencia' : 'Identificar Nueva Área' }}
            </h2>
            <p class="text-sm text-gray-500 font-medium mt-1 ml-10">
                {{ isset($area) ? 'Modifica los datos y tipo de la dependencia' : 'Registra una nueva oficina o institución externa' }}
            </p>
        </div>
        <a href="{{ route('admin.areas.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50 transition-colors shadow-sm">
            <i class="ph ph-arrow-left mr-2"></i> P. de Áreas
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <form action="{{ isset($area) ? route('admin.areas.update', $area) : route('admin.areas.store') }}" method="POST">
            @csrf
            @if(isset($area))
                @method('PUT')
            @endif
            
            <div class="p-6 md:p-8">
                <!-- Nombre Area -->
                <div class="mb-8">
                    <label for="nombre" class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">Nombre Completo del Área / Institución <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="ph ph-buildings text-lg"></i>
                        </div>
                        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $area->nombre ?? '') }}" required placeholder="Ej. Gerencia Regional de Desarrollo Social o Policía Nacional del Perú" class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('nombre') border-red-500 @enderror">
                    </div>
                    @error('nombre')<p class="mt-1 text-xs text-red-500 font-medium ml-1"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                </div>

                <!-- Tipo de Area -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3 ml-1">Contexto Lógico del Destino (Condiciona PDFs) <span class="text-red-500">*</span></label>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Opción Interna -->
                        <div class="relative">
                            <input type="radio" name="es_interna" id="es_interna_1" value="1" class="peer sr-only" {{ old('es_interna', isset($area) ? $area->es_interna : 1) == 1 ? 'checked' : '' }}>
                            <label for="es_interna_1" class="flex flex-col p-5 border-2 border-gray-200 rounded-2xl cursor-pointer transition-all hover:bg-gray-50 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/50">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center text-indigo-700">
                                        <i class="ph-fill ph-building text-2xl mr-2"></i>
                                        <span class="font-bold">Área Interna (Sede GORE)</span>
                                    </div>
                                    <div class="w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-indigo-600 flex items-center justify-center flex-shrink-0">
                                        <div class="w-2.5 h-2.5 rounded-full bg-indigo-600 opacity-0 peer-checked:opacity-100 transition-opacity"></div>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 font-medium mb-3">Dependencias dentro de las instalaciones del Gobierno Regional. Su desplazamiento requiere estricto control.</p>
                                <div class="mt-auto">
                                    <span class="inline-flex items-center text-[10px] font-bold uppercase tracking-wider bg-indigo-100 text-indigo-800 px-2 py-1 rounded">
                                        Generará Acta de Entrega y Guía
                                    </span>
                                </div>
                            </label>
                        </div>

                        <!-- Opción Externa -->
                        <div class="relative">
                            <input type="radio" name="es_interna" id="es_interna_0" value="0" class="peer sr-only" {{ old('es_interna', isset($area) ? $area->es_interna : 1) == 0 ? 'checked' : '' }}>
                            <label for="es_interna_0" class="flex flex-col p-5 border-2 border-gray-200 rounded-2xl cursor-pointer transition-all hover:bg-gray-50 peer-checked:border-orange-500 peer-checked:bg-orange-50/50">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center text-orange-700">
                                        <i class="ph-fill ph-globe-hemisphere-west text-2xl mr-2"></i>
                                        <span class="font-bold">Institución Externa</span>
                                    </div>
                                    <div class="w-5 h-5 rounded-full border-2 border-gray-300 peer-checked:border-orange-500 flex items-center justify-center flex-shrink-0">
                                        <div class="w-2.5 h-2.5 rounded-full bg-orange-500 opacity-0 peer-checked:opacity-100 transition-opacity"></div>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 font-medium mb-3">Dependencias u órganos fuera de las instalaciones principales (Municipios, PNP, Redes Salud, etc).</p>
                                <div class="mt-auto">
                                    <span class="inline-flex items-center text-[10px] font-bold uppercase tracking-wider bg-orange-100 text-orange-800 px-2 py-1 rounded">
                                        Generará solo el Acta
                                    </span>
                                </div>
                            </label>
                        </div>
                    </div>
                    @error('es_interna')<p class="mt-2 text-xs text-red-500 font-medium ml-1"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                </div>

                <hr class="my-8 border-gray-100">

                <!-- Campos de Contacto -->
                <div class="mb-4">
                    <h3 class="text-base font-bold text-gray-800 mb-4 flex items-center">
                        <i class="ph-fill ph-address-book text-gray-400 mr-2 text-xl"></i> Información de Contacto (Opcional)
                    </h3>
                    <p class="text-xs text-gray-500 mb-5">Si el área es interna, el teléfono principal que ingreses aquí se aplicará y sincronizará en <b>todas</b> las demás áreas internas automáticamente.</p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Teléfono -->
                        <div>
                            <label for="telefono" class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">Teléfono Principal</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                    <i class="ph ph-phone text-lg"></i>
                                </div>
                                <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $area->telefono ?? '') }}" placeholder="Ej. 064-123456" class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('telefono') border-red-500 @enderror">
                            </div>
                            @error('telefono')<p class="mt-1 text-xs text-red-500 font-medium ml-1">{{ $message }}</p>@enderror
                        </div>

                        <!-- Anexo Jefe -->
                        <div>
                            <label for="anexo_jefe" class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">Anexo del Jefe</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                    <i class="ph ph-phone-call text-lg"></i>
                                </div>
                                <input type="text" id="anexo_jefe" name="anexo_jefe" value="{{ old('anexo_jefe', $area->anexo_jefe ?? '') }}" placeholder="Ej. 105" class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('anexo_jefe') border-red-500 @enderror">
                            </div>
                            @error('anexo_jefe')<p class="mt-1 text-xs text-red-500 font-medium ml-1">{{ $message }}</p>@enderror
                        </div>

                        <!-- Anexo Secretaria -->
                        <div>
                            <label for="anexo_secretaria" class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">Anexo de Secretaria</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                    <i class="ph ph-phone-call text-lg"></i>
                                </div>
                                <input type="text" id="anexo_secretaria" name="anexo_secretaria" value="{{ old('anexo_secretaria', $area->anexo_secretaria ?? '') }}" placeholder="Ej. 106" class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('anexo_secretaria') border-red-500 @enderror">
                            </div>
                            @error('anexo_secretaria')<p class="mt-1 text-xs text-red-500 font-medium ml-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-5 bg-gray-50 border-t border-gray-100 flex items-center justify-end rounded-b-2xl">
                <button type="submit" class="inline-flex justify-center items-center py-3 px-6 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-gore-red hover:bg-[#8A202F] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gore-red transition-all transform hover:-translate-y-0.5">
                    <i class="ph-bold ph-floppy-disk mr-2 text-lg"></i> {{ isset($area) ? 'Guardar Cambios' : 'Registrar Área' }}
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Custom logic for radio button visual tick */
    input[type="radio"]:checked + label .w-5 {
        border-color: currentColor;
    }
    input[type="radio"]#es_interna_1:checked + label .w-5 { border-color: #4f46e5; }
    input[type="radio"]#es_interna_0:checked + label .w-5 { border-color: #f97316; }
    
    input[type="radio"]#es_interna_1:checked + label .w-2\.5 { opacity: 1; }
    input[type="radio"]#es_interna_0:checked + label .w-2\.5 { opacity: 1; }
</style>
@endsection
