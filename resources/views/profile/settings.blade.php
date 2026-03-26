@extends('layouts.app')

@section('title', 'Mi Configuración')

@section('content')
<div class="max-w-3xl mx-auto flex flex-col gap-6">
    <!-- Header -->
    <div>
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 tracking-tight flex items-center gap-3">
            <i class="ph-fill ph-user-circle-gear text-gore-red text-3xl"></i> Mi Perfil y Configuración
        </h2>
        <p class="text-sm text-gray-500 dark:text-gray-400 font-medium mt-1 ml-11">Actualiza tus datos personales y cambia tu contraseña de acceso</p>
    </div>

    <!-- Profile Info Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="bg-gore-red px-6 py-5 flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-white/20 border-2 border-white/30 flex items-center justify-center text-white text-2xl font-black uppercase select-none">
                {{ substr($user->nombres, 0, 1) }}{{ substr($user->apellidos, 0, 1) }}
            </div>
            <div>
                <h3 class="text-white font-extrabold text-lg leading-tight">{{ $user->nombres }} {{ $user->apellidos }}</h3>
                <span class="inline-flex items-center mt-1 px-2.5 py-0.5 rounded text-[10px] font-bold bg-white/20 text-white uppercase tracking-widest">
                    <i class="ph-fill ph-{{ $user->rol === 'admin' ? 'shield-star' : ($user->rol === 'operador' ? 'headset' : 'user') }} mr-1"></i> {{ $user->rol }}
                </span>
            </div>
        </div>
        
        <!-- Update Personal Data -->
        <div class="p-6 sm:p-8">
            <h4 class="text-sm font-bold text-gray-700 dark:text-gray-300 uppercase tracking-widest mb-5 flex items-center gap-2">
                <i class="ph-fill ph-note-pencil text-gray-400 text-lg"></i> Información Personal
            </h4>
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="nombres" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5 ml-1">Nombres</label>
                        <input type="text" id="nombres" name="nombres" value="{{ old('nombres', $user->nombres) }}" required
                            class="block w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-700/50 focus:bg-white dark:focus:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all">
                    </div>
                    <div>
                        <label for="apellidos" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5 ml-1">Apellidos</label>
                        <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos', $user->apellidos) }}" required
                            class="block w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-700/50 focus:bg-white dark:focus:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all">
                    </div>
                    <div>
                        <label for="celular" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5 ml-1">
                            Celular <span class="text-gray-400 font-normal text-xs">(Opcional)</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <i class="ph ph-phone text-lg"></i>
                            </div>
                            <input type="tel" id="celular" name="celular" value="{{ old('celular', $user->celular) }}"
                                class="block w-full pl-11 pr-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-700/50 focus:bg-white dark:focus:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-300 transition-all">
                        </div>
                    </div>
                    <div>
                        <label for="cargo" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5 ml-1">
                            Cargo <span class="text-gray-400 font-normal text-xs">(Opcional)</span>
                        </label>
                        <input type="text" id="cargo" name="cargo" value="{{ old('cargo', $user->cargo) }}" placeholder="Ej: Director de Finanzas"
                            class="block w-full px-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-700/50 focus:bg-white dark:focus:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-300 transition-all">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="inline-flex items-center px-6 py-3 bg-gore-red text-white rounded-xl text-sm font-bold shadow-md hover:bg-[#8A202F] transition-all transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gore-red">
                        <i class="ph-bold ph-floppy-disk mr-2 text-lg"></i> Guardar Datos
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Change Password Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6 sm:p-8">
        <h4 class="text-sm font-bold text-gray-700 dark:text-gray-300 uppercase tracking-widest mb-5 flex items-center gap-2">
            <i class="ph-fill ph-lock-key text-gray-400 text-lg"></i> Cambiar Contraseña de Acceso
        </h4>

        <form action="{{ route('profile.password') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="current_password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5 ml-1">Contraseña Actual</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i class="ph ph-lock text-lg"></i>
                    </div>
                    <input type="password" id="current_password" name="current_password" required placeholder="Ingresa tu contraseña actual"
                        class="block w-full pl-11 pr-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-700/50 focus:bg-white dark:focus:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('current_password') border-red-400 @enderror">
                </div>
                @error('current_password')
                    <p class="mt-1.5 text-xs text-red-500 font-semibold ml-1 flex items-center gap-1"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5 ml-1">Nueva Contraseña</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <i class="ph ph-lock-open text-lg"></i>
                        </div>
                        <input type="password" id="password" name="password" required placeholder="Mín. 6 caracteres"
                            class="block w-full pl-11 pr-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-700/50 focus:bg-white dark:focus:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('password') border-red-400 @enderror">
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-500 font-semibold ml-1 flex items-center gap-1"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5 ml-1">Confirmar Nueva Contraseña</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <i class="ph ph-lock-open text-lg"></i>
                        </div>
                        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Repite la nueva contraseña"
                            class="block w-full pl-11 pr-4 py-3 border border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-gray-100 bg-gray-50 dark:bg-gray-700/50 focus:bg-white dark:focus:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all">
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-gray-100 dark:border-gray-700">
                <p class="text-xs text-gray-400 dark:text-gray-500 font-medium flex items-center gap-1.5">
                    <i class="ph-fill ph-info text-gray-300 dark:text-gray-600 text-lg"></i>
                    Mínimo 6 caracteres. No compartir con nadie.
                </p>
                <button type="submit" class="inline-flex items-center px-6 py-3 bg-gray-800 dark:bg-gray-600 text-white rounded-xl text-sm font-bold shadow-md hover:bg-gray-900 dark:hover:bg-gray-500 transition-all transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-700">
                    <i class="ph-bold ph-key mr-2 text-lg"></i> Actualizar Contraseña
                </button>
            </div>
        </form>
    </div>

    <!-- Account Info (Read-only) -->
    <div class="bg-gray-50 dark:bg-gray-800/60 rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
        <h4 class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
            <i class="ph-fill ph-identification-card text-gray-400 text-lg"></i> Datos de Cuenta (Solo lectura)
        </h4>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
            <div>
                <p class="font-semibold text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wide mb-1">DNI</p>
                <p class="font-mono font-bold text-gray-900 dark:text-gray-100">{{ $user->dni }}</p>
            </div>
            <div>
                <p class="font-semibold text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wide mb-1">Nivel de Acceso</p>
                <span class="inline-flex items-center px-2.5 py-1 rounded text-[10px] font-bold tracking-widest uppercase
                    {{ $user->rol === 'admin' ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300 border border-red-200 dark:border-red-700' : ($user->rol === 'operador' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-300 border border-blue-200 dark:border-blue-700' : 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 border border-gray-200 dark:border-gray-600') }}">
                    {{ $user->rol }}
                </span>
            </div>
            <div>
                <p class="font-semibold text-gray-500 dark:text-gray-400 text-xs uppercase tracking-wide mb-1">Registrado</p>
                <p class="font-medium text-gray-700 dark:text-gray-300">{{ $user->created_at->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
