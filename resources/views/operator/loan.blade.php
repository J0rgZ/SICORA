@extends('layouts.app')

@section('title', 'Nuevo Préstamo')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center">
                <i class="ph-fill ph-handshake text-gore-red mr-3 text-3xl"></i> Nuevo Préstamo de Equipo
            </h2>
            <p class="text-sm text-gray-500 font-medium mt-1 ml-10">Creación de Acta y/o Guía de Desplazamiento</p>
        </div>
        <a href="{{ route('operator.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50 transition-colors shadow-sm">
            <i class="ph ph-arrow-left mr-2"></i> Panel de Operador
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Sidebar / Info Panel -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Radio Info -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <h5 class="text-sm font-bold text-gray-800 uppercase tracking-wider flex items-center mb-4 border-b border-gray-100 pb-3">
                    <i class="ph-fill ph-radio mr-2 text-gore-red text-lg"></i> Equipo a Prestar
                </h5>
                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide">Número de Serie</p>
                        <p class="text-xl font-bold font-mono text-gray-900 mt-0.5">{{ $radio->nro_serie }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wide">Marca y Modelo</p>
                        <p class="text-sm text-gray-800 font-medium mt-0.5">{{ $radio->marca }} {{ $radio->modelo }}</p>
                    </div>
                    <div class="p-3 bg-gray-50 rounded-lg border border-gray-100 mt-2">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-1">Estado Físico Actual</p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-gray-700">{{ $radio->area ? $radio->area->nombre : 'Sin Área' }}</span>
                            <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded font-medium">{{ $radio->estado_operativo }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Context Info -->
            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-5 relative overflow-hidden">
                <i class="ph-fill ph-info border-blue-500 text-[100px] text-blue-500 opacity-5 absolute -right-4 -bottom-4 z-0"></i>
                <div class="relative z-10">
                    <h6 class="text-blue-800 font-bold text-sm mb-2 flex items-center"><i class="ph-fill ph-lightbulb mr-2 text-blue-500"></i> ¿Cómo funciona?</h6>
                    <p class="text-xs text-blue-700 leading-relaxed font-medium">1. Busca al responsable por su DNI.<br>2. Selecciona el área destino.<br>3. <strong class="text-blue-900">Importante:</strong> Si el área es Interna, el sistema generará Acta y Guía. Si es Externa, solo Acta de Entrega.</p>
                </div>
            </div>
        </div>

        <!-- Main Form -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <form action="{{ route('operator.loan.store') }}" method="POST" class="h-full flex flex-col">
                @csrf
                <input type="hidden" name="radio_id" value="{{ $radio->id }}">
                
                <div class="p-6 sm:p-8 flex-1">
                    <h5 class="text-lg font-bold text-gray-900 flex items-center mb-6">
                        <span class="w-8 h-8 rounded-full bg-red-50 text-gore-red flex items-center justify-center mr-3 text-sm">1</span>
                        Identificación del Responsable Receptor
                    </h5>
                    
                    <div class="space-y-5">
                        <!-- DNI Search -->
                        <div>
                            <label for="dni" class="block text-sm font-semibold text-gray-700 mb-1">Documento de Identidad (DNI) <span class="text-red-500">*</span></label>
                            <div class="flex flex-col sm:flex-row gap-3">
                                <div class="relative flex-1 group">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="ph ph-identification-card text-gray-400 group-focus-within:text-gore-red transition-colors text-xl"></i>
                                    </div>
                                    <input type="text" id="dni" name="dni" required maxlength="8" placeholder="DNI de 8 dígitos" class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('dni') border-red-500 @enderror">
                                </div>
                                <button type="button" id="btn-search-dni" class="shrink-0 px-6 py-3 bg-gray-800 text-white text-sm font-semibold rounded-xl hover:bg-gray-900 transition-colors shadow-sm focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 flex items-center justify-center">
                                    <i class="ph ph-magnifying-glass mr-2 text-lg"></i> Validar
                                </button>
                            </div>
                            <div id="dni-feedback" class="mt-2 text-sm min-h-[20px] transition-all"></div>
                            @error('dni')<p class="mt-1 text-xs text-red-500 font-medium flex items-center"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
                            <div>
                                <label for="nombres" class="block text-sm font-semibold text-gray-700 mb-1">Nombres <span class="text-red-500">*</span></label>
                                <input type="text" id="nombres" name="nombres" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-gore-red focus:bg-white transition-colors">
                            </div>
                            <div>
                                <label for="apellidos" class="block text-sm font-semibold text-gray-700 mb-1">Apellidos <span class="text-red-500">*</span></label>
                                <input type="text" id="apellidos" name="apellidos" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-gore-red focus:bg-white transition-colors">
                            </div>
                            <div>
                                <label for="celular" class="block text-sm font-semibold text-gray-700 mb-1">Teléfono Celular <span class="text-xs text-gray-400 font-normal ml-1">(Opcional)</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="ph ph-phone text-gray-400"></i></div>
                                    <input type="tel" id="celular" name="celular" class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-gore-red focus:bg-white transition-colors">
                                </div>
                            </div>
                            <div>
                                <label for="cargo" class="block text-sm font-semibold text-gray-700 mb-1">Cargo Institucional <span class="text-xs text-gray-400 font-normal ml-1">(Opcional)</span></label>
                                <input type="text" id="cargo" name="cargo" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 text-gray-900 text-sm rounded-xl focus:ring-gore-red focus:bg-white transition-colors">
                            </div>
                        </div>
                    </div>

                    <h5 class="text-lg font-bold text-gray-900 flex items-center mb-6 mt-10 border-t border-gray-100 pt-8">
                        <span class="w-8 h-8 rounded-full bg-red-50 text-gore-red flex items-center justify-center mr-3 text-sm">2</span>
                        Destino y Logística Operativa
                    </h5>
                    
                    <div>
                        <label for="area_destino_id" class="block text-sm font-semibold text-gray-700 mb-2">Área Destino del Equipo <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="area_destino_id" name="area_destino_id" required class="appearance-none w-full px-4 py-3.5 bg-white border border-gray-300 shadow-sm text-gray-900 text-base rounded-xl focus:ring-2 focus:ring-gore-red focus:border-gore-red pr-10 hover:border-gray-400 transition-colors cursor-pointer" onchange="highlightAreaType(this)">
                                <option value="" disabled selected>Despliegue para seleccionar el área...</option>
                                @foreach($areas as $area)
                                    <option value="{{ $area->id }}" data-es-interna="{{ $area->es_interna ? 'true' : 'false' }}">
                                        {{ $area->nombre }} - [{{ $area->es_interna ? 'Dependencia Interna GORE' : 'Institución Externa' }}]
                                    </option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500"><i class="ph ph-caret-down text-lg"></i></div>
                        </div>
                        <div id="area-alert" class="hidden mt-3 p-3 rounded-lg border flex items-start">
                            <i id="area-alert-icon" class="text-xl mt-0.5 mr-2"></i>
                            <p id="area-alert-text" class="text-sm font-medium"></p>
                        </div>
                        @error('area_destino_id')<p class="mt-1 text-xs text-red-500 font-medium"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="px-6 py-5 bg-gray-50 flex items-center justify-end rounded-b-2xl border-t border-gray-100">
                    <button type="submit" class="inline-flex justify-center items-center py-3 px-6 border border-transparent rounded-xl shadow-lg shadow-red-500/20 text-sm font-bold text-white bg-gore-red hover:bg-[#8A202F] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gore-red transition-all transform hover:-translate-y-0.5">
                        Generar Préstamo y Documentos <i class="ph ph-files ml-2 text-xl"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function highlightAreaType(select) {
        const option = select.options[select.selectedIndex];
        const isInterna = option.getAttribute('data-es-interna') === 'true';
        const alertBox = document.getElementById('area-alert');
        const alertIcon = document.getElementById('area-alert-icon');
        const alertText = document.getElementById('area-alert-text');
        
        alertBox.classList.remove('hidden', 'bg-indigo-50', 'border-indigo-100', 'text-indigo-800', 'bg-orange-50', 'border-orange-100', 'text-orange-800');
        alertIcon.className = 'text-xl mt-0.5 mr-2 ph-fill';
        
        if (isInterna) {
            alertBox.classList.add('bg-indigo-50', 'border-indigo-100', 'text-indigo-800');
            alertIcon.classList.add('ph-buildings', 'text-indigo-600');
            alertText.innerHTML = "Has seleccionado una <strong>Dependencia Interna</strong>. Se generará automáticamente el <em>Acta de Entrega</em> y la <em>Guía de Desplazamiento</em>.";
        } else {
            alertBox.classList.add('bg-orange-50', 'border-orange-100', 'text-orange-800');
            alertIcon.classList.add('ph-globe-hemisphere-west', 'text-orange-600');
            alertText.innerHTML = "Has seleccionado una <strong>Institución Externa</strong>. Solo se generará el <em>Acta de Entrega</em> por defecto.";
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const btnSearch = document.getElementById('btn-search-dni');
        const inputDni = document.getElementById('dni');
        const inputNombres = document.getElementById('nombres');
        const inputApellidos = document.getElementById('apellidos');
        const inputCelular = document.getElementById('celular');
        const inputCargo = document.getElementById('cargo');
        const feedback = document.getElementById('dni-feedback');

        btnSearch.addEventListener('click', function() {
            const dni = inputDni.value.trim();
            if(dni.length !== 8) {
                feedback.innerHTML = '<span class="text-red-500 font-medium flex items-center"><i class="ph-fill ph-warning-circle mr-1"></i> El DNI debe tener 8 dígitos exactos.</span>';
                return;
            }

            feedback.innerHTML = '<span class="text-blue-500 font-medium flex items-center animate-pulse"><i class="ph ph-spinner-gap animate-spin mr-1"></i> Buscando en base de datos...</span>';

            fetch('{{ route('operator.user.search') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ dni: dni })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    inputNombres.value = data.data.nombres;
                    inputApellidos.value = data.data.apellidos;
                    inputCelular.value = data.data.celular || '';
                    inputCargo.value = data.data.cargo || '';
                    feedback.innerHTML = '<span class="text-green-600 font-medium flex items-center"><i class="ph-fill ph-check-circle mr-1"></i> Usuario encontrado en el sistema. Puedes modificar si es necesario.</span>';
                    
                    // visual feedback for populated inputs
                    [inputNombres, inputApellidos].forEach(el => {
                        el.classList.add('bg-green-50');
                        setTimeout(() => el.classList.remove('bg-green-50'), 1000);
                    });
                } else {
                    inputNombres.value = '';
                    inputApellidos.value = '';
                    inputCelular.value = '';
                    inputCargo.value = '';
                    feedback.innerHTML = '<span class="text-orange-500 font-medium flex items-center"><i class="ph-fill ph-info mr-1"></i> Usuario no registrado. Completa los datos inferiores para agregarlo.</span>';
                    inputNombres.focus();
                }
            })
            .catch(error => {
                feedback.innerHTML = '<span class="text-red-500 font-medium flex items-center"><i class="ph-fill ph-warning-circle mr-1"></i> Error de conexión al buscar DNI.</span>';
            });
        });
    });
</script>
@endpush
@endsection
