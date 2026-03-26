@extends('layouts.app')

@section('title', 'Nuevo Préstamo Masivo')

@section('content')
<div class="flex flex-col gap-6 max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Préstamo Masivo de Radios</h2>
            <p class="text-sm text-gray-500 mt-1">Selecciona múltiples radios para generar una sola Acta de Entrega.</p>
        </div>
        <a href="{{ route('operator.dashboard') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium text-sm flex items-center">
            <i class="ph ph-arrow-left mr-2"></i> Volver al Panel
        </a>
    </div>
    
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center">
            <i class="ph-fill ph-warning-circle text-xl mr-3"></i>
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('operator.massive.prestamo.store') }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        <!-- Destination Info -->
        <div class="p-6 md:p-8 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2"><i class="ph-fill ph-user-focus text-gore-red"></i> Datos del Destinatario</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="dni" class="block text-sm font-semibold text-gray-800 mb-2">DNI del Responsable</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i class="ph ph-identification-card text-gray-400"></i>
                        </div>
                        <input type="text" id="dni" name="dni" value="{{ old('dni') }}" required maxlength="8" class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gore-red" placeholder="Ingrese 8 dígitos">
                    </div>
                </div>
                <div>
                    <label for="area_destino_id" class="block text-sm font-semibold text-gray-800 mb-2">Área Destino</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <i class="ph ph-buildings text-gray-400"></i>
                        </div>
                        <select id="area_destino_id" name="area_destino_id" required class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gore-red appearance-none bg-white">
                            <option value="">Seleccione un área...</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}" {{ old('area_destino_id') == $area->id ? 'selected' : '' }}>{{ $area->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Equiment Selection -->
        <div class="p-6 md:p-8">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="ph-fill ph-walkie-talkie text-gore-red"></i> Equipos a Prestar
                <span class="text-xs font-normal px-2.5 py-1 bg-green-50 text-green-700 rounded-full border border-green-200 ml-2" id="selectedCount">0 seleccionados</span>
            </h3>
            
            <div class="border border-gray-200 rounded-xl overflow-hidden max-h-[400px] overflow-y-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead class="bg-gray-50 sticky top-0 z-10 border-b border-gray-200 shadow-sm">
                        <tr>
                            <th class="px-4 py-3 w-12 text-center">
                                <input type="checkbox" id="selectAll" class="w-4 h-4 text-gore-red border-gray-300 rounded focus:ring-gore-red">
                            </th>
                            <th class="px-4 py-3 font-semibold text-gray-600">Nro Serie</th>
                            <th class="px-4 py-3 font-semibold text-gray-600">Código Patrimonial</th>
                            <th class="px-4 py-3 font-semibold text-gray-600">Modelo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($radiosDisponibles as $radio)
                        <tr class="hover:bg-red-50/40 transition-colors group cursor-pointer" onclick="document.getElementById('radio_{{ $radio->id }}').click()">
                            <td class="px-4 py-3 text-center" onclick="event.stopPropagation()">
                                <input type="checkbox" name="radio_ids[]" value="{{ $radio->id }}" id="radio_{{ $radio->id }}" class="radio-checkbox w-4 h-4 text-gore-red border-gray-300 rounded focus:ring-gore-red">
                            </td>
                            <td class="px-4 py-3 font-mono font-medium text-gray-900">{{ $radio->nro_serie }}</td>
                            <td class="px-4 py-3 font-mono text-gray-600">{{ $radio->cod_patrimonial ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $radio->modelo }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                <i class="ph-fill ph-warning-circle text-3xl text-gray-300 mb-2"></i>
                                <p>No hay radios disponibles en OTI en este momento.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="px-6 py-4 md:px-8 border-t border-gray-100 bg-gray-50 flex justify-end">
            <button type="submit" id="submitBtn" disabled class="px-8 py-3 bg-gore-red hover:bg-[#8A202F] text-white font-bold rounded-xl shadow-md transition-all flex items-center focus:ring-4 focus:ring-gore-red/30 disabled:opacity-50 disabled:cursor-not-allowed">
                <i class="ph-bold ph-file-pdf mr-2 text-lg"></i> Proceder y Generar Acta
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.radio-checkbox');
        const selectedCount = document.getElementById('selectedCount');
        const submitBtn = document.getElementById('submitBtn');

        function updateState() {
            const checked = document.querySelectorAll('.radio-checkbox:checked').length;
            selectedCount.textContent = checked + (checked === 1 ? ' seleccionado' : ' seleccionados');
            submitBtn.disabled = checked === 0;
            selectAll.checked = checked === checkboxes.length && checkboxes.length > 0;
        }

        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
            updateState();
        });

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateState);
        });
    });
</script>
@endsection
