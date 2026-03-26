@extends('layouts.app')

@section('title', isset($user) ? 'Editar Usuario' : 'Nuevo Usuario')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight flex items-center">
                <i class="ph-fill {{ isset($user) ? 'ph-pencil-simple' : 'ph-user-plus' }} text-gore-red mr-3 text-3xl"></i> 
                {{ isset($user) ? 'Editar Usuario' : 'Crear Usuario' }}
            </h2>
            <p class="text-sm text-gray-500 font-medium mt-1 ml-10">
                {{ isset($user) ? 'Modificar datos de acceso y permisos' : 'Registrar nuevo administrador, operador o usuario base' }}
            </p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 text-sm font-medium rounded-lg text-gray-700 hover:bg-gray-50 transition-colors shadow-sm">
            <i class="ph ph-arrow-left mr-2"></i> Volver
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <form action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST">
            @csrf
            @if(isset($user))
                @method('PUT')
            @endif
            
            <div class="p-6 md:p-8 space-y-6">
                <!-- Row 1: DNI y Rol -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="dni" class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">Documento de Identidad (DNI) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="ph ph-identification-card text-lg"></i>
                            </div>
                            <input type="text" id="dni" name="dni" value="{{ old('dni', $user->dni ?? '') }}" required maxlength="8" class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('dni') border-red-500 @enderror">
                        </div>
                        @error('dni')<p class="mt-1 text-xs text-red-500 font-medium ml-1"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="rol" class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">Nivel de Acceso (Rol) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select id="rol" name="rol" required class="appearance-none block w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all pr-10 @error('rol') border-red-500 @enderror">
                                <option value="" disabled {{ !isset($user) ? 'selected' : '' }}>Selecciona un rol...</option>
                                <option value="admin" {{ old('rol', $user->rol ?? '') === 'admin' ? 'selected' : '' }}>Administrador Total</option>
                                <option value="operador" {{ old('rol', $user->rol ?? '') === 'operador' ? 'selected' : '' }}>Operador OTI</option>
                                <option value="usuario" {{ old('rol', $user->rol ?? '') === 'usuario' ? 'selected' : '' }}>Usuario General Institucional</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500"><i class="ph ph-caret-down"></i></div>
                        </div>
                        @error('rol')<p class="mt-1 text-xs text-red-500 font-medium ml-1"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>
                </div>

                <!-- Row 2: Nombres y Apellidos -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nombres" class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">Nombres Completos <span class="text-red-500">*</span></label>
                        <input type="text" id="nombres" name="nombres" value="{{ old('nombres', $user->nombres ?? '') }}" required class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('nombres') border-red-500 @enderror">
                        @error('nombres')<p class="mt-1 text-xs text-red-500 font-medium ml-1"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="apellidos" class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">Apellidos Completos <span class="text-red-500">*</span></label>
                        <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos', $user->apellidos ?? '') }}" required class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('apellidos') border-red-500 @enderror">
                        @error('apellidos')<p class="mt-1 text-xs text-red-500 font-medium ml-1"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                    </div>
                </div>

                <!-- Row 3: Security -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">
                        Contraseña 
                        @if(isset($user))
                            <span class="text-xs text-gray-400 font-normal ml-1">(Deja en blanco para no modificar)</span>
                        @else
                            <span class="text-red-500">*</span>
                        @endif
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                            <i class="ph ph-lock-key text-lg"></i>
                        </div>
                        <input type="password" id="password" name="password" {{ isset($user) ? '' : 'required' }} placeholder="Min. 6 caracteres" class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gore-red focus:border-transparent transition-all @error('password') border-red-500 @enderror">
                    </div>
                    @error('password')<p class="mt-1 text-xs text-red-500 font-medium ml-1"><i class="ph-fill ph-warning-circle mr-1"></i>{{ $message }}</p>@enderror
                </div>

                <div class="border-t border-gray-100 my-4"></div>

                <!-- Row 4: Optional fields -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-2">
                    <div>
                        <label for="celular" class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">Teléfono Celular <span class="text-xs text-gray-400 font-normal ml-1">(Opcional)</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                                <i class="ph ph-phone text-lg"></i>
                            </div>
                            <input type="tel" id="celular" name="celular" value="{{ old('celular', $user->celular ?? '') }}" class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gray-300 transition-all">
                        </div>
                    </div>

                    <div>
                        <label for="cargo" class="block text-sm font-semibold text-gray-700 mb-1.5 ml-1">Cargo Institucional <span class="text-xs text-gray-400 font-normal ml-1">(Opcional)</span></label>
                        <input type="text" id="cargo" name="cargo" value="{{ old('cargo', $user->cargo ?? '') }}" placeholder="Ej. Director de Finanzas" class="block w-full px-4 py-3 border border-gray-200 rounded-xl text-gray-900 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-gray-300 transition-all">
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-5 bg-gray-50 border-t border-gray-100 flex items-center justify-end rounded-b-2xl">
                <button type="submit" class="inline-flex justify-center items-center py-3 px-6 border border-transparent rounded-xl shadow-md text-sm font-bold text-white bg-gore-red hover:bg-[#8A202F] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gore-red transition-all transform hover:-translate-y-0.5">
                    <i class="ph-bold ph-floppy-disk mr-2 text-lg"></i> {{ isset($user) ? 'Guardar Cambios' : 'Registrar Nuevo Usuario' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
