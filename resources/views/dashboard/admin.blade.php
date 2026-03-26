@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col gap-6">
    <!-- Welcome Banner -->
    <div class="bg-gore-red rounded-2xl p-6 text-white relative overflow-hidden shadow-lg">
        <div class="absolute -right-10 -top-10 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -left-8 -bottom-8 w-40 h-40 bg-black/15 rounded-full blur-2xl"></div>
        <div class="relative z-10">
            <p class="text-red-100 text-sm font-semibold uppercase tracking-widest mb-1">Panel de Control</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Bienvenido, {{ auth()->user()->nombres }} 👋
            </h2>
            <p class="text-red-100 text-sm font-medium mt-2 max-w-lg">
                Hoy es {{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}. Revisa el estado actual del inventario y los últimos movimientos del sistema.
            </p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4">
        @php
            $stats = [
                ['label' => 'Total Radios', 'value' => $totalRadios, 'icon' => 'ph-radio', 'color' => 'blue'],
                ['label' => 'Operativos', 'value' => $operativos, 'icon' => 'ph-cell-signal-full', 'color' => 'emerald'],
                ['label' => 'En Préstamo', 'value' => $enPrestamo, 'icon' => 'ph-swap', 'color' => 'indigo'],
                ['label' => 'No Oper.', 'value' => $malogrados, 'icon' => 'ph-warning-circle', 'color' => 'orange'],
                ['label' => 'Usuarios', 'value' => $totalUsuarios, 'icon' => 'ph-users', 'color' => 'violet'],
                ['label' => 'Áreas', 'value' => $totalAreas, 'icon' => 'ph-buildings', 'color' => 'sky'],
            ];
            $colorMap = [
                'blue' => 'bg-blue-50 dark:bg-blue-900/20 text-blue-500 dark:text-blue-400',
                'emerald' => 'bg-emerald-50 dark:bg-emerald-900/20 text-emerald-500 dark:text-emerald-400',
                'indigo' => 'bg-indigo-50 dark:bg-indigo-900/20 text-indigo-500 dark:text-indigo-400',
                'orange' => 'bg-orange-50 dark:bg-orange-900/20 text-orange-500 dark:text-orange-400',
                'violet' => 'bg-violet-50 dark:bg-violet-900/20 text-violet-500 dark:text-violet-400',
                'sky' => 'bg-sky-50 dark:bg-sky-900/20 text-sky-500 dark:text-sky-400',
            ];
        @endphp

        @foreach($stats as $stat)
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-5 flex flex-col items-start gap-3">
            <div class="w-10 h-10 rounded-xl {{ $colorMap[$stat['color']] }} flex items-center justify-center">
                <i class="ph-fill {{ $stat['icon'] }} text-xl"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">{{ $stat['label'] }}</p>
                <h3 class="text-3xl font-extrabold text-gray-900 dark:text-gray-100 mt-0.5">{{ $stat['value'] }}</h3>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Quick Access -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <a href="{{ route('admin.inventory') }}" class="group bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-6 flex items-center gap-4 shadow-sm hover:shadow-md hover:border-gore-red dark:hover:border-gore-red transition-all duration-200">
            <div class="w-14 h-14 bg-red-50 dark:bg-gore-red/20 text-gore-red rounded-2xl flex items-center justify-center transition-transform group-hover:scale-110">
                <i class="ph-fill ph-radio text-2xl"></i>
            </div>
            <div>
                <h4 class="font-bold text-gray-900 dark:text-gray-100">Inventario de Radios</h4>
                <p class="text-xs text-gray-500 dark:text-gray-400 font-medium mt-1">Gestionar equipos registrados</p>
            </div>
            <i class="ph ph-arrow-right ml-auto text-gray-300 dark:text-gray-600 group-hover:text-gore-red group-hover:translate-x-1 transition-all"></i>
        </a>
        <a href="{{ route('admin.users.index') }}" class="group bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-6 flex items-center gap-4 shadow-sm hover:shadow-md hover:border-blue-400 dark:hover:border-blue-500 transition-all duration-200">
            <div class="w-14 h-14 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-2xl flex items-center justify-center transition-transform group-hover:scale-110">
                <i class="ph-fill ph-users text-2xl"></i>
            </div>
            <div>
                <h4 class="font-bold text-gray-900 dark:text-gray-100">Gestión de Usuarios</h4>
                <p class="text-xs text-gray-500 dark:text-gray-400 font-medium mt-1">Alta, baja y roles de acceso</p>
            </div>
            <i class="ph ph-arrow-right ml-auto text-gray-300 dark:text-gray-600 group-hover:text-blue-500 group-hover:translate-x-1 transition-all"></i>
        </a>
        <a href="{{ route('admin.areas.index') }}" class="group bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-6 flex items-center gap-4 shadow-sm hover:shadow-md hover:border-indigo-400 dark:hover:border-indigo-500 transition-all duration-200">
            <div class="w-14 h-14 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-2xl flex items-center justify-center transition-transform group-hover:scale-110">
                <i class="ph-fill ph-buildings text-2xl"></i>
            </div>
            <div>
                <h4 class="font-bold text-gray-900 dark:text-gray-100">Áreas y Dependencias</h4>
                <p class="text-xs text-gray-500 dark:text-gray-400 font-medium mt-1">Registrar gerencias y oficinas</p>
            </div>
            <i class="ph ph-arrow-right ml-auto text-gray-300 dark:text-gray-600 group-hover:text-indigo-500 group-hover:translate-x-1 transition-all"></i>
        </a>
    </div>

    <!-- Recent Loans -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                    <i class="ph-fill ph-clock-counter-clockwise text-gore-red text-xl"></i> Préstamos Recientes
                </h3>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 font-medium">Últimos 5 movimientos registrados</p>
            </div>
            <a href="{{ route('admin.inventory') }}" class="text-xs font-bold text-gore-red hover:underline flex items-center gap-1">
                Ver todos <i class="ph ph-arrow-right"></i>
            </a>
        </div>
        <div class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse($prestamosRecientes as $mov)
            <div class="px-6 py-4 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center flex-shrink-0">
                    <i class="ph-fill ph-radio text-lg"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-sm text-gray-900 dark:text-gray-100 truncate">{{ $mov->radio->marca }} {{ $mov->radio->modelo }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 font-medium mt-0.5 truncate">
                        Destino: <strong>{{ $mov->destino?->nombres }}</strong> &bull; {{ $mov->areaDestino?->nombre }}
                    </p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-xs text-gray-400 dark:text-gray-500 font-mono">{{ $mov->fecha_movimiento->format('d/m/Y') }}</p>
                    <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-700 uppercase">
                        {{ $mov->tipo_movimiento }}
                    </span>
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center">
                <i class="ph-fill ph-clock text-4xl text-gray-300 dark:text-gray-600 mb-3 block"></i>
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">No hay movimientos recientes registrados.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
