<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial Público - SICORA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center py-10 px-4">

    <!-- Header App -->
    <div class="w-full max-w-2xl text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white border border-gray-200 mb-4 shadow-sm">
            <img src="{{ asset('assets/logo.png') }}" alt="GORE Logo" class="w-8 h-8 object-contain">
        </div>
        <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Consulta de Historial SICORA</h1>
        <p class="text-sm text-gray-500 font-medium mt-1">Verifica tus préstamos activos e históricos</p>
    </div>

    <!-- Search Box -->
    <div class="w-full max-w-2xl bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100 mb-6">
        <div class="p-6 md:p-8 bg-gore-red text-white relative overflow-hidden text-center">
            <div class="absolute inset-0 bg-black/10 z-0"></div>
            <div class="relative z-10">
                <form action="{{ route('public.history') }}" method="GET" class="max-w-md mx-auto">
                    <label for="dni" class="block text-sm font-bold text-red-50 mb-3 uppercase tracking-widest text-left">Documento de Identidad</label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative flex-1 group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="ph-fill ph-identification-card text-gray-400 group-focus-within:text-gore-red transition-colors text-xl"></i>
                            </div>
                            <input type="text" id="dni" name="dni" value="{{ request('dni') }}" required maxlength="8" placeholder="Ingrese DNI (8 dígitos)" class="block w-full pl-12 pr-4 py-3.5 rounded-xl text-gray-900 bg-white focus:outline-none focus:ring-4 focus:ring-red-500/30 transition-shadow text-base font-semibold shadow-inner">
                        </div>
                        <button type="submit" class="shrink-0 px-8 py-3.5 bg-gray-900 text-white text-sm font-bold rounded-xl hover:bg-black transition-colors shadow-lg focus:ring-4 focus:ring-gray-900/40">
                            Consultar <i class="ph-bold ph-magnifying-glass ml-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if (request()->has('dni'))
            <div class="p-6 md:p-8">
                @if (!$user)
                    <div class="text-center py-10 px-4">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-red-50 border border-red-100 mb-4">
                            <i class="ph-fill ph-user-minus text-4xl text-red-400"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900">Usuario no encontrado</h4>
                        <p class="text-sm text-gray-500 mt-2 max-w-xs mx-auto">No existen registros vinculados a este número de DNI en la base de datos de SICORA.</p>
                    </div>
                @else
                    <div class="mb-6 pb-4 border-b border-gray-100">
                        <h3 class="text-sm font-bold text-gray-800 uppercase tracking-widest flex items-center">
                            <i class="ph-fill ph-clock-counter-clockwise text-gore-red mr-2 text-xl"></i> Resultados Encontrados
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">Registros de: <strong class="text-gray-900">{{ $user->nombres }} {{ $user->apellidos }}</strong></p>
                    </div>

                    <div class="space-y-4">
                        @forelse ($movimientos as $movimiento)
                        <div class="bg-gray-50 border border-gray-200 rounded-2xl p-5 relative overflow-hidden group">
                            <!-- left decorative bar -->
                            <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-blue-500 rounded-l-2xl"></div>
                            
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between mb-3 gap-2 pl-3">
                                <div>
                                    <h4 class="text-base font-bold text-gray-900 leading-tight">Equipo: {{ $movimiento->radio->marca }} {{ $movimiento->radio->modelo }}</h4>
                                    <p class="text-xs text-gray-500 font-medium mt-1">S/N: <strong class="font-mono">{{ $movimiento->radio->nro_serie }}</strong> &bull; Patrimonial: {{ $movimiento->radio->cod_patrimonial ?? 'N/A' }}</p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-1 bg-white border border-gray-200 rounded text-xs font-bold text-gray-600 shadow-sm shrink-0">
                                    <i class="ph-fill ph-calendar text-gray-400 mr-1.5"></i> {{ $movimiento->fecha_movimiento->format('d/m/Y H:i') }}
                                </span>
                            </div>
                            
                            <div class="mt-4 pt-3 border-t border-gray-200/60 pl-3">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                                    <div class="flex items-center text-gray-600 font-medium">
                                        <i class="ph-fill ph-buildings text-blue-500 mr-2 text-lg"></i>
                                        <span>Área Destino: <strong>{{ $movimiento->areaDestino->nombre }}</strong></span>
                                    </div>
                                    <div class="flex flex-wrap items-center sm:justify-end gap-1.5">
                                        @foreach ($movimiento->documentos as $doc)
                                            <span class="inline-flex items-center px-2 py-0.5 bg-yellow-50 text-yellow-800 border border-yellow-200 text-[10px] font-bold uppercase rounded">
                                                {{ $doc->tipo_documento }} {{ substr($doc->nro_documento, -5) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <i class="ph-fill ph-info text-4xl text-gray-300 mb-3 block"></i>
                            <p class="text-sm font-medium text-gray-500">No existen movimientos o préstamos asociados a tu usuario.</p>
                        </div>
                        @endforelse
                    </div>
                @endif
            </div>
        @endif
    </div>
    
    <div class="text-center px-4 mt-auto pt-8 pb-4">
        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">&copy; 2026 SICORA - OTI Tacna<br><span class="opacity-60 font-normal normal-case">Oficina de Tecnología de la Información</span></p>
    </div>
</body>
</html>
