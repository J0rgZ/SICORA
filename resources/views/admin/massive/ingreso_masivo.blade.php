@extends('layouts.app')

@section('title', 'Ingreso Masivo a OTI')

@section('content')
<div class="flex flex-col gap-6 max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Ingreso Masivo a OTI</h2>
            <p class="text-sm text-gray-500 mt-1">Recibe múltiples radios desde Patrimonio escaneando sus códigos.</p>
        </div>
        <a href="{{ route('admin.inventory') }}" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors font-medium text-sm flex items-center">
            <i class="ph ph-arrow-left mr-2"></i> Volver a Inventario
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl flex items-center">
            <i class="ph-fill ph-check-circle text-xl mr-3"></i>
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl flex items-center">
            <i class="ph-fill ph-warning-circle text-xl mr-3"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 md:p-8">
        <form action="{{ route('admin.massive.ingreso.store') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label for="nro_guia" class="block text-sm font-semibold text-gray-800 mb-2">Nro. de Guía de Ingreso</label>
                <input type="text" id="nro_guia" name="nro_guia" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-mono" placeholder="Ej. GUIA-001-2026" required>
            </div>

            <div class="mb-6">
                <label for="codigos" class="block text-sm font-semibold text-gray-800 mb-2">Códigos Patrimoniales o Nros de Serie <span class="text-gray-400 font-normal">(Separados por comas)</span></label>
                <div class="p-3 bg-blue-50 rounded-xl mb-3 flex items-start gap-3">
                    <i class="ph-fill ph-info text-blue-500 text-xl mt-0.5"></i>
                    <p class="text-sm text-blue-800">Usa una lectora de código de barras configurada para agregar una <kbd class="px-1.5 py-0.5 bg-white border border-gray-300 rounded text-xs font-mono ml-1">,</kbd> después de cada lectura.</p>
                </div>
                <textarea id="codigos" name="codigos" rows="6" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all font-mono text-sm leading-relaxed" placeholder="1234567890, 0987654321, ..."></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md transition-all flex items-center focus:ring-4 focus:ring-blue-500/30">
                    <i class="ph-bold ph-download-simple mr-2"></i> Procesar Ingreso
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
