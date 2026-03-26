@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center">
                <i class="ph-fill ph-users text-gore-red mr-3 text-3xl"></i> Gestión de Usuarios
            </h2>
            <p class="text-sm text-gray-500 font-medium mt-1 ml-10">Administración de accesos y configuración de roles del sistema</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="mt-4 sm:mt-0 inline-flex items-center px-4 py-2 bg-gore-red text-sm font-bold rounded-lg text-white hover:bg-[#8A202F] transition-all shadow-md hover:-translate-y-0.5">
            <i class="ph-bold ph-user-plus mr-2 text-lg"></i> Registrar Usuario
        </a>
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
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="ph ph-magnifying-glass text-gray-400 text-lg"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por DNI, Nombres o Apellidos..." class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent text-sm transition-colors">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex justify-center items-center px-6 py-2.5 border border-gray-200 rounded-xl shadow-sm text-sm font-bold text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-colors">
                    Buscar
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.users.index') }}" class="inline-flex justify-center items-center px-4 py-2.5 border border-red-200 rounded-xl text-sm font-bold text-red-600 bg-red-50 hover:bg-red-100 transition-colors" title="Limpiar búsqueda">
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
                    <tr class="bg-gray-50 border-b border-gray-200 mb-0 text-xs uppercase tracking-wider text-gray-500 font-bold">
                        <th class="px-6 py-4 border-r border-gray-100 last:border-0 w-24">DNI</th>
                        <th class="px-6 py-4 border-r border-gray-100 last:border-0">Identificación</th>
                        <th class="px-6 py-4 border-r border-gray-100 last:border-0 w-32">Nivel de Rol</th>
                        <th class="px-6 py-4 border-r border-gray-100 last:border-0 w-24 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse ($users as $user)
                    <tr class="hover:bg-red-50/30 transition-colors group">
                        <td class="px-6 py-4 text-gray-900 font-mono font-bold tracking-wide">
                            {{ $user->dni }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center text-xs font-bold mr-3 border border-gray-200 uppercase">{{ substr($user->nombres, 0, 1) }}{{ substr($user->apellidos, 0, 1) }}</div>
                                <div>
                                    <span class="text-gray-900 font-bold block">{{ $user->nombres }} {{ $user->apellidos }}</span>
                                </div>
                                @if($user->id === auth()->id())
                                    <span class="ml-3 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-green-100 text-green-800 border border-green-200">
                                        TÚ
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $badgeClass = 'bg-gray-100 text-gray-800 border-gray-200';
                                if ($user->rol == 'admin') {
                                    $badgeClass = 'bg-red-100 text-red-800 border-red-200';
                                } elseif ($user->rol == 'operador') {
                                    $badgeClass = 'bg-blue-100 text-blue-800 border-blue-200';
                                }
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold tracking-widest uppercase border {{ $badgeClass }}">
                                <i class="ph-fill {{ $user->rol == 'admin' ? 'ph-shield-star' : ($user->rol == 'operador' ? 'ph-headset' : 'ph-user') }} mr-1"></i>
                                {{ $user->rol }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <a href="{{ route('admin.users.edit', $user) }}" class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors border border-transparent hover:border-blue-200" title="Editar Rol o Datos">
                                    <i class="ph-bold ph-pencil-simple text-lg"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('ATENCIÓN: ¿Seguro que deseas eliminar este usuario? Si tiene actas, los registros podrían perder la integridad o quedar huérfanos.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors border border-transparent hover:border-red-200" title="Dar de baja">
                                        <i class="ph-bold ph-trash text-lg"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-16 text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4 border border-gray-200">
                                <i class="ph-bold ph-users text-3xl text-gray-400"></i>
                            </div>
                            <h3 class="text-sm font-bold text-gray-900">No se encontraron registros</h3>
                            <p class="text-xs text-gray-500 mt-1">Acota tu búsqueda o intenta con otro parámetro.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($users->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex items-center justify-between">
            {{ $users->links('vendor.pagination.tailwind') }}
        </div>
        @endif
    </div>
</div>
@endsection
