@extends('layouts.app')

@section('title', 'Registrar Nueva Radio')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center"><i class="ph-fill ph-plus-circle text-gore-red mr-2"></i> Alta de Equipo</h2>
            <p class="text-sm text-gray-500 font-medium mt-1">Registro manual individual en el inventario</p>
        </div>
        <a href="{{ route('admin.inventory') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50 transition-colors shadow-sm">
            <i class="ph ph-arrow-left mr-2"></i> Volver al inventario
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <form action="{{ route('admin.inventory.store') }}" method="POST" enctype="multipart/form-data" class="divide-y divide-gray-100">
            @csrf
            
            <!-- Equipo Section -->
            <div class="p-6 sm:p-8">
                <h5 class="text-base font-bold text-gray-900 flex items-center mb-6"><i class="ph-fill ph-radio mr-2 text-gore-red text-xl"></i> Datos Técnicos del Equipo</h5>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="sm:col-span-2 lg:col-span-1">
                        <label for="nro_serie" class="block text-sm font-semibold text-gray-700 mb-1">Número de Serie <span class="text-red-500">*</span></label>
                        <input type="text" id="nro_serie" name="nro_serie" value="{{ old('nro_serie') }}" required placeholder="Obligatorio (Único)" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-gore-red focus:border-gore-red focus:bg-white transition-colors @error('nro_serie') border-red-500 border-2 @enderror">
                        @error('nro_serie')<p class="mt-1 flex items-center text-xs text-red-500 font-medium"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-1 lg:col-span-1">
                        <label for="cod_patrimonial" class="block text-sm font-semibold text-gray-700 mb-1">Código Patrimonial</label>
                        <input type="text" id="cod_patrimonial" name="cod_patrimonial" value="{{ old('cod_patrimonial') }}" placeholder="Opcional" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-gore-red focus:border-gore-red focus:bg-white transition-colors">
                        @error('cod_patrimonial')<p class="mt-1 flex items-center text-xs text-red-500 font-medium"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>
                    
                    <div class="sm:col-span-1 lg:col-span-1">
                        <label for="estado_operativo" class="block text-sm font-semibold text-gray-700 mb-1">Estado Operativo <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="estado_operativo" name="estado_operativo" required class="appearance-none w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-gore-red focus:border-gore-red focus:bg-white transition-colors pr-10">
                                <option value="Operativo" {{ old('estado_operativo') == 'Operativo' ? 'selected' : '' }}>Operativo</option>
                                <option value="Regular" {{ old('estado_operativo') == 'Regular' ? 'selected' : '' }}>Regular</option>
                                <option value="Mantenimiento" {{ old('estado_operativo') == 'Mantenimiento' ? 'selected' : '' }}>En Mantenimiento</option>
                                <option value="Malo" {{ old('estado_operativo') == 'Malo' ? 'selected' : '' }}>Malo</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <i class="ph ph-caret-down"></i>
                            </div>
                        </div>
                        @error('estado_operativo')<p class="mt-1 flex items-center text-xs text-red-500 font-medium"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2 lg:col-span-1">
                        <label for="marca" class="block text-sm font-semibold text-gray-700 mb-1">Marca <span class="text-red-500">*</span></label>
                        <input type="text" id="marca" name="marca" value="{{ old('marca', 'Motorola') }}" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-gore-red focus:border-gore-red focus:bg-white transition-colors">
                        @error('marca')<p class="mt-1 flex items-center text-xs text-red-500 font-medium"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-1 lg:col-span-1">
                        <label for="modelo" class="block text-sm font-semibold text-gray-700 mb-1">Modelo <span class="text-red-500">*</span></label>
                        <input type="text" id="modelo" name="modelo" value="{{ old('modelo', 'DEP450') }}" required class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-gore-red focus:border-gore-red focus:bg-white transition-colors">
                        @error('modelo')<p class="mt-1 flex items-center text-xs text-red-500 font-medium"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2 lg:col-span-1">
                        <label for="proyecto_origen" class="block text-sm font-semibold text-gray-700 mb-1">Proyecto de Origen <span class="text-xs text-gray-400 font-normal">(Opcional)</span></label>
                        <input type="text" id="proyecto_origen" name="proyecto_origen" value="{{ old('proyecto_origen') }}" placeholder="Ej. Proyecto Banda Ancha 2023" class="w-full px-4 py-2.5 bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-gore-red focus:border-gore-red focus:bg-white transition-colors">
                        @error('proyecto_origen')<p class="mt-1 flex items-center text-xs text-red-500 font-medium"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <!-- Asignación Section -->
            <div class="p-6 sm:p-8 bg-gray-50/50">
                <h5 class="text-base font-bold text-gray-900 flex items-center mb-2"><i class="ph-fill ph-map-pin mr-2 text-gore-red text-xl"></i> Asignación Inicial</h5>
                <div class="mb-5 p-3 bg-indigo-50 border border-indigo-200 rounded-xl flex items-center text-sm text-indigo-800">
                    <i class="ph-fill ph-info text-indigo-500 text-lg mr-2 flex-shrink-0"></i>
                    <span>Todo equipo se da de alta bajo custodia de <b>OTI</b>. Para transferir a otra área, use la opción de <b>Mover Radio</b> desde el inventario.</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Área Actual (Custodia Inicial)</label>
                        @if(isset($otiArea))
                            <input type="hidden" name="area_actual_id" value="{{ $otiArea->id }}">
                            <div class="w-full px-4 py-2.5 bg-indigo-50 border border-indigo-200 text-indigo-800 text-sm rounded-xl font-bold flex items-center">
                                <i class="ph-fill ph-building mr-2"></i> {{ $otiArea->nombre }} (OTI)
                            </div>
                        @else
                            <select id="area_actual_id" name="area_actual_id" required class="appearance-none w-full px-4 py-2.5 bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-gore-red focus:border-gore-red transition-colors pr-10 shadow-sm">
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}" {{ old('area_actual_id') == $area->id ? 'selected' : '' }}>{{ $area->nombre }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div>
                        <label for="responsable_actual_id" class="block text-sm font-semibold text-gray-700 mb-1">Usuario Responsable <span class="text-xs text-gray-400 font-normal ml-1">(Opcional)</span></label>
                        <div class="relative">
                            <select id="responsable_actual_id" name="responsable_actual_id" class="appearance-none w-full px-4 py-2.5 bg-white border border-gray-300 text-gray-900 text-sm rounded-xl focus:ring-gore-red focus:border-gore-red transition-colors pr-10 shadow-sm">
                                <option value="" selected>Sin Asignar Inmediatamente</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('responsable_actual_id') == $user->id ? 'selected' : '' }}>{{ $user->nombres }} {{ $user->apellidos }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-500">
                                <i class="ph ph-caret-down"></i>
                            </div>
                        </div>
                        @error('responsable_actual_id')<p class="mt-1 flex items-center text-xs text-red-500 font-medium"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <!-- Accesorios Section -->
            <div class="p-6 sm:p-8">
                <h5 class="text-base font-bold text-gray-900 flex items-center mb-2"><i class="ph-fill ph-package mr-2 text-gore-red text-xl"></i> Accesorios Incluidos</h5>
                <p class="text-xs text-gray-500 mb-5">Marca qué accesorios están presentes físicamente junto con la radio al momento de su ingreso a OTI.</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                    @foreach([
                        ['field' => 'inc_bateria',      'label' => 'Batería',      'icon' => 'ph-battery-full'],
                        ['field' => 'inc_antena',       'label' => 'Antena',        'icon' => 'ph-broadcast'],
                        ['field' => 'inc_cargador',     'label' => 'Cargador',      'icon' => 'ph-plugs'],
                        ['field' => 'inc_power_supply', 'label' => 'Power Supply',  'icon' => 'ph-lightning'],
                        ['field' => 'inc_belt_clip',    'label' => 'Belt Clip',     'icon' => 'ph-paperclip'],
                    ] as $acc)
                    <label for="{{ $acc['field'] }}" class="flex flex-col items-center justify-center p-3 border-2 border-dashed border-gray-200 rounded-xl cursor-pointer hover:bg-green-50 hover:border-green-400 transition-all has-[:checked]:bg-green-50 has-[:checked]:border-green-500">
                        <input type="checkbox" id="{{ $acc['field'] }}" name="{{ $acc['field'] }}" value="1" checked
                               class="sr-only peer">
                        <i class="ph-fill {{ $acc['icon'] }} text-2xl mb-1.5 text-gray-300 peer-checked:text-green-500"></i>
                        <span class="text-xs font-bold text-gray-500 text-center peer-checked:text-green-700">{{ $acc['label'] }}</span>
                        <span class="text-[10px] font-bold text-gray-300 peer-checked:text-green-500 mt-0.5 uppercase tracking-widest peer-checked:block">Incluido</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <!-- Docs Section -->
            <div class="p-6 sm:p-8">
                <h5 class="text-base font-bold text-gray-900 flex items-center mb-6"><i class="ph-fill ph-file-pdf mr-2 text-gore-red text-xl"></i> Documentación de Origen <span class="bg-gray-100 text-gray-600 text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded ml-2">Opcional</span></h5>
                
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-5 flex items-start">
                    <i class="ph-fill ph-info text-blue-500 text-xl mt-0.5 mr-3 flex-shrink-0"></i>
                    <p class="text-sm text-blue-800 leading-relaxed font-medium">Si adjuntas un archivo PDF, el sistema lo catalogará automáticamente como la <strong>Guía de Desplazamiento Inicial</strong> y abrirá un movimiento de préstamo directo hacia el área y responsable configurados. El operador serás tú.</p>
                </div>

                <div>
                    <label for="guia_pdf" class="block text-sm font-semibold text-gray-700 mb-2">Guía de Desplazamiento Escaneada <span class="text-xs text-gray-400 font-normal ml-1">(Solo PDF)</span></label>
                    <input type="file" id="guia_pdf" name="guia_pdf" accept=".pdf" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gore-red file:text-white hover:file:bg-[#8A202F] file:transition-colors file:cursor-pointer border border-gray-200 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                    @error('guia_pdf')<p class="mt-1 flex items-center text-xs text-red-500 font-medium"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                </div>
            </div>

            <!-- Footer / Submit -->
            <div class="px-6 py-5 bg-gray-50 flex items-center justify-end rounded-b-2xl border-t border-gray-100">
                <button type="submit" class="inline-flex justify-center items-center py-2.5 px-6 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-gore-red hover:bg-[#8A202F] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gore-red transition-all transform hover:-translate-y-0.5">
                    <i class="ph-bold ph-check text-lg mr-2"></i> Confirmar y Guardar Registro
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
