@extends('layouts.app')

@section('title', 'Finalizar Préstamo - Documentos')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center">
                <i class="ph-fill ph-files text-gore-red mr-3 text-3xl"></i> Documentos del Préstamo
            </h2>
            <p class="text-sm text-gray-500 font-medium mt-1">Sube y gestiona el Acta de Entrega y Guía de Desplazamiento física</p>
        </div>
        <a href="{{ route('operator.dashboard') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50 transition-colors shadow-sm">
            <i class="ph ph-arrow-left mr-2"></i> Panel Principal
        </a>
    </div>

    @if(!$movimientoActivo)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-12 text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-green-50 rounded-full mb-5 border border-green-100">
                <i class="ph-fill ph-check-circle text-5xl text-green-500"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Sin préstamos activos</h3>
            <p class="text-gray-500 font-medium max-w-sm mx-auto">La radio serie {{ $radio->nro_serie }} actualmente no se encuentra en estado de préstamo y está habilitada.</p>
            <a href="{{ route('operator.dashboard') }}" class="mt-6 inline-flex items-center px-6 py-2.5 bg-gore-red text-white text-sm font-bold rounded-lg hover:bg-[#8A202F] shadow-md transition-colors">Volver al Panel</a>
        </div>
    @else
        <div class="space-y-6">
            <!-- Pts 1. Descargas -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex items-center">
                    <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center mr-3">1</span>
                    <div>
                        <h4 class="text-base font-bold text-gray-900">Documentos del Sistema (Originales)</h4>
                        <p class="text-xs text-gray-500 font-medium">Descarga e imprime para firma física de ambas partes (OTI y Receptor).</p>
                    </div>
                </div>
                
                <div class="p-6 md:p-8 flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('operator.acta.download', $movimientoActivo->id) }}" target="_blank" class="flex-1 flex flex-col items-center justify-center p-6 border-2 border-dashed border-gray-200 rounded-xl hover:border-gore-red hover:bg-red-50 transition-all group">
                        <i class="ph-fill ph-file-pdf text-4xl text-gray-400 group-hover:text-gore-red mb-3 drop-shadow-sm"></i>
                        <span class="text-sm font-bold text-gray-700 group-hover:text-gore-red">Descargar Acta</span>
                        <span class="text-xs text-gray-500 text-center mt-1">Obligatorio para concluir proceso</span>
                    </a>
                    
                    @php
                        $hasGuia = $movimientoActivo->documentos->where('tipo_documento', 'guia')->first();
                    @endphp
                    
                    @if($hasGuia)
                    <a href="{{ route('operator.guia.download', $movimientoActivo->id) }}" target="_blank" class="flex-1 flex flex-col items-center justify-center p-6 border-2 border-dashed border-gray-200 rounded-xl hover:border-yellow-500 hover:bg-yellow-50 transition-all group">
                        <i class="ph-fill ph-file-pdf text-4xl text-gray-400 group-hover:text-yellow-600 mb-3 drop-shadow-sm"></i>
                        <span class="text-sm font-bold text-gray-700 group-hover:text-yellow-700">Descargar Guía de Traslado</span>
                        <span class="text-xs text-gray-500 text-center mt-1">Requisito para salidas internas</span>
                    </a>
                    @endif
                </div>
            </div>

            <!-- Pts 2. Resumen Estado -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Status List -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center">
                        <i class="ph-fill ph-check-square text-green-500 text-xl mr-2"></i>
                        <h4 class="text-sm font-bold text-gray-900 uppercase tracking-wider">Estado de Trámites</h4>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @foreach($movimientoActivo->documentos as $doc)
                            <li class="px-6 py-4 flex items-center justify-between hover:bg-gray-50 transition-colors">
                                <div>
                                    <span class="text-sm font-bold text-gray-800 uppercase">{{ $doc->tipo_documento }}</span>
                                    <p class="text-xs text-gray-500 mt-0.5 font-mono">{{ $doc->nro_documento }}</p>
                                </div>
                                <div>
                                    @if($doc->ruta_pdf_escaneado)
                                        <a href="{{ Storage::url($doc->ruta_pdf_escaneado) }}" target="_blank" class="inline-flex items-center px-3 py-1.5 bg-green-50 text-green-700 text-xs font-bold rounded-full border border-green-200 hover:bg-green-100 transition-colors" title="Ver documento firmado archivado">
                                            <i class="ph-bold ph-check text-base mr-1"></i> Archivado
                                        </a>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-600 text-xs font-bold rounded-full border border-gray-200">
                                            <i class="ph-bold ph-hourglass text-base mr-1"></i> Pendiente
                                        </span>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Pts 3. Form Upload -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden relative">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex items-center">
                        <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center mr-3">2</span>
                        <div>
                            <h4 class="text-base font-bold text-gray-900">Subir Documento Firmado</h4>
                        </div>
                    </div>
                    
                    <form action="{{ route('operator.loan.documents.store', $radio->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
                        @csrf
                        <input type="hidden" name="movimiento_id" value="{{ $movimientoActivo->id }}">
                        
                        <div class="mb-4">
                            <label for="tipo_documento" class="block text-sm font-semibold text-gray-700 mb-2">Documento a registrar</label>
                            <div class="relative">
                                <select id="tipo_documento" name="tipo_documento" required class="appearance-none w-full px-4 py-3 bg-gray-50 border border-gray-300 shadow-sm text-gray-900 text-sm rounded-xl focus:ring-2 focus:ring-gore-red focus:border-gore-red pr-10 transition-colors cursor-pointer font-medium uppercase tracking-wide">
                                    <option value="acta">Acta de Entrega</option>
                                    @if($hasGuia)
                                    <option value="guia">Guía de Desplazamiento</option>
                                    @endif
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500"><i class="ph ph-caret-down text-lg"></i></div>
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label for="pdf_escaneado" class="block text-sm font-semibold text-gray-700 mb-2">Archivo PDF Físico Escaneado <span class="text-red-500">*</span></label>
                            <input type="file" id="pdf_escaneado" name="pdf_escaneado" accept=".pdf" required class="block w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-gray-800 file:text-white hover:file:bg-black file:transition-colors file:cursor-pointer border border-gray-200 rounded-xl cursor-pointer bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-800 @error('pdf_escaneado') border-red-500 @enderror">
                            <p class="text-xs text-gray-400 mt-2 font-medium">Límite de tamaño: 10MB.</p>
                            @error('pdf_escaneado')<p class="mt-1 text-xs text-red-500 font-medium flex items-center"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="w-full inline-flex justify-center items-center py-3.5 mt-2 px-6 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all transform hover:-translate-y-0.5">
                            <i class="ph-bold ph-upload-simple mr-2 text-lg"></i> Procesar Subida de PDF
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
