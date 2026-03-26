<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de Cambio - SICORA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
        <!-- Header -->
        <div class="bg-gore-red text-white p-8 text-center relative overflow-hidden">
            <div class="absolute inset-0 bg-black/10 z-0"></div>
            <div class="relative z-10">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm border border-white/30 mb-4 shadow-inner">
                    <img src="{{ asset('assets/logo.png') }}" alt="GORE Logo" class="w-8 h-8 object-contain opacity-90" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <i class="ph-bold ph-arrows-left-right text-3xl hidden"></i>
                </div>
                <h1 class="text-2xl font-bold tracking-tight mb-1 drop-shadow-sm">Solicitud de Cambio</h1>
                <p class="text-red-100 text-sm font-medium">Traspaso de Responsabilidad de Equipo</p>
            </div>
        </div>

        <div class="p-8">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-2xl flex items-start animate-fade-in">
                    <i class="ph-fill ph-check-circle text-green-500 text-2xl mr-3 mt-0.5"></i>
                    <div>
                        <h4 class="text-sm font-bold text-green-800">¡Solicitud Enviada!</h4>
                        <p class="text-xs text-green-700 mt-1 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Info Radio -->
            <div class="bg-gray-50 rounded-2xl p-5 mb-6 border border-gray-100 shadow-inner">
                <div class="flex items-center mb-4 pb-3 border-b border-gray-200">
                    <i class="ph-fill ph-radio text-gray-400 text-xl mr-2"></i>
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-widest">Equipo OTI Identificado</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500 font-semibold">Serie Patrimonial</span>
                        <span class="text-sm font-bold font-mono text-gray-900 bg-white px-2 py-1 rounded border border-gray-200 shadow-sm">{{ $radio->nro_serie }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-gray-500 font-semibold">Marca y Modelo</span>
                        <span class="text-sm font-semibold text-gray-700">{{ $radio->marca }} {{ $radio->modelo }}</span>
                    </div>
                    <div class="flex justify-between items-center pt-2 mt-2 border-t border-gray-200 dashed">
                        <span class="text-xs text-gray-500 font-semibold">Responsable Actual</span>
                        <span class="text-sm font-medium text-gray-800 text-right">{{ $radio->responsable ? $radio->responsable->nombres . ' ' . $radio->responsable->apellidos : 'No Asignado' }}</span>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('public.qr.submit', $radio->id) }}" method="POST" class="space-y-5">
                @csrf
                
                <div class="mb-4">
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-widest mb-4 flex items-center">
                        <i class="ph-fill ph-user-plus text-gore-red mr-2"></i> Nuevo Responsable
                    </h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="nuevo_dni" class="block text-xs font-bold text-gray-600 mb-1.5 ml-1">Documento de Identidad (DNI) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="ph ph-identification-card text-gray-400 text-lg"></i></div>
                                <input type="text" id="nuevo_dni" name="nuevo_dni" value="{{ old('nuevo_dni') }}" required maxlength="8" placeholder="DNI exacto (8 dígitos)" class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('nuevo_dni') border-red-500 @enderror">
                            </div>
                            @error('nuevo_dni')<p class="mt-1 text-xs text-red-500 font-medium ml-1 flex items-center"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="nuevo_nombre" class="block text-xs font-bold text-gray-600 mb-1.5 ml-1">Nombres y Apellidos <span class="text-red-500">*</span></label>
                            <input type="text" id="nuevo_nombre" name="nuevo_nombre" value="{{ old('nuevo_nombre') }}" required placeholder="Ingrese el nombre completo" class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('nuevo_nombre') border-red-500 @enderror">
                            @error('nuevo_nombre')<p class="mt-1 text-xs text-red-500 font-medium ml-1 flex items-center"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="nueva_area_id" class="block text-xs font-bold text-gray-600 mb-1.5 ml-1">Área o Institución Destino <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <select id="nueva_area_id" name="nueva_area_id" required class="appearance-none block w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all pr-10 hover:border-gray-300 font-medium text-sm @error('nueva_area_id') border-red-500 @enderror">
                                    <option value="" disabled selected>Seleccione la dependencia...</option>
                                    @foreach($areas as $area)
                                        <option value="{{ $area->id }}">{{ $area->nombre }} [{{ $area->es_interna ? 'GORE' : 'Externa' }}]</option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500"><i class="ph ph-caret-down"></i></div>
                            </div>
                            @error('nueva_area_id')<p class="mt-1 text-xs text-red-500 font-medium ml-1 flex items-center"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100 flex items-start mt-6">
                    <i class="ph-fill ph-info text-blue-500 text-xl mr-3 shrink-0"></i>
                    <p class="text-[11px] text-blue-800 leading-relaxed font-medium">Al enviar esta solicitud, declaro recibir la responsabilidad sobre este equipo en las condiciones descritas y el operador OTI procederá a generar el Acta respectiva.</p>
                </div>

                <button type="submit" class="w-full mt-6 py-4 px-6 border border-transparent rounded-xl shadow-lg shadow-red-500/20 text-sm font-bold text-white bg-gore-red hover:bg-[#8A202F] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gore-red transition-all transform hover:-translate-y-0.5 active:translate-y-0 flex justify-center items-center">
                    Enviar Solicitud <i class="ph-bold ph-paper-plane-tilt ml-2 text-lg"></i>
                </button>
            </form>
        </div>
        
        <div class="bg-gray-50 p-4 text-center border-t border-gray-100">
            <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-widest">Gobierno Regional de Tacna - OTI</p>
        </div>
    </div>
</body>
</html>
