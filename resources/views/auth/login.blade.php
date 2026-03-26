@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex w-full items-center justify-center p-4 sm:p-6 lg:p-8" x-data="{ 
    isSubmitting: false, 
    showErrorAlert: {{ $errors->any() ? 'true' : 'false' }},
    errorMessage: '{{ $errors->first() ?? '' }}'
}">
    
    <!-- Alpine.js Toast Notification for Errors -->
    <div x-show="showErrorAlert" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 -translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 sm:scale-100"
         x-transition:leave-end="opacity-0 sm:scale-95"
         class="fixed top-6 right-6 md:top-10 md:right-10 z-50 max-w-sm w-full bg-white shadow-xl rounded-2xl border-l-4 border-red-500 overflow-hidden" 
         style="display: none;">
        <div class="p-4 flex items-start">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                    <i class="ph-fill ph-warning-circle text-red-500 text-xl"></i>
                </div>
            </div>
            <div class="ml-4 w-0 flex-1 pt-0.5">
                <p class="text-sm font-bold text-gray-900">Error de Autenticación</p>
                <p class="mt-1 text-sm text-gray-500 font-medium" x-text="errorMessage"></p>
            </div>
            <div class="ml-4 flex-shrink-0 flex">
                <button @click="showErrorAlert = false" class="bg-white rounded-md inline-flex text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    <span class="sr-only">Cerrar</span>
                    <i class="ph-bold ph-x text-lg"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Wide Premium Card -->
    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[600px] border border-gray-100/50">
        
        <!-- Left Banner: Institutional Area (Red Area) -->
        <div class="w-full md:w-5/12 lg:w-1/2 bg-gore-red text-white p-10 lg:p-14 flex flex-col justify-between relative overflow-hidden group">
            <!-- Background Abstract Effects -->
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-white/10 rounded-full blur-3xl transition-transform duration-700 group-hover:scale-110"></div>
            <div class="absolute left-0 bottom-0 w-full h-1/2 bg-gradient-to-t from-black/40 to-transparent pointer-events-none z-0"></div>
            <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-black/20 rounded-full blur-2xl"></div>

            <!-- Top: Logo & Title -->
            <div class="relative z-10">
                <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.12)] mb-8 inline-flex items-center justify-center w-24 h-24 border border-white/20 transform transition duration-500 hover:rotate-3 hover:scale-105">
                    <img src="{{ asset('assets/logo.png') }}" alt="GORE Tacna" class="w-full h-full object-contain drop-shadow-lg" onerror="this.outerHTML='<i class=\'ph-fill ph-shield-check text-5xl text-white\'></i>'">
                </div>
                <h1 class="text-4xl lg:text-5xl font-extrabold text-white tracking-tight drop-shadow-md leading-tight mb-2">
                    SICORA
                </h1>
                <p class="text-red-50 text-base lg:text-lg font-bold tracking-wide uppercase opacity-90 drop-shadow-sm">
                    Sistema de Control de Radios
                </p>
                <div class="w-16 h-1.5 bg-white/30 rounded-full mt-6 mb-6"></div>
                <p class="text-red-100 text-sm lg:text-base leading-relaxed font-medium">
                    Plataforma oficial del Gobierno Regional de Tacna para el control patrimonial, préstamos y seguimiento del estado operativo de radios de comunicación a nivel institucional.
                </p>
            </div>

            <!-- Bottom: Motto / Footer inside red block -->
            <div class="relative z-10 mt-12 flex items-center justify-between text-white/70 text-sm font-semibold">
                <span class="italic">"La que mira de frente al mañana"</span>
                <i class="ph-fill ph-check-badge text-xl text-white/50"></i>
            </div>
        </div>

        <!-- Right Form: Login Area -->
        <div class="w-full md:w-7/12 lg:w-1/2 p-8 md:p-14 lg:p-16 flex flex-col justify-center bg-white relative">
            
            <!-- Description -->
            <div class="mb-10 text-center md:text-left">
                <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-3 tracking-tight">Bienvenido de nuevo</h2>
                <p class="text-sm text-gray-500 font-medium leading-relaxed max-w-sm mx-auto md:mx-0">
                    Ingresa con tu DNI para acceder como <span class="text-gore-red font-bold">Administrador</span>, <span class="text-blue-600 font-bold">Operador</span> o <span class="text-gray-800 font-bold">Usuario</span> y ver tus equipos.
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6" @submit="isSubmitting = true; showErrorAlert = false;">
                @csrf
                
                <!-- Focus effects on inputs -->
                <div>
                    <label for="dni" class="block text-sm font-bold text-gray-700 mb-2 ml-1">Documento de Identidad (DNI)</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-gore-red transition-colors">
                            <i class="ph-fill ph-identification-card text-xl"></i>
                        </div>
                        <input id="dni" type="text" 
                            inputmode="numeric"
                            maxlength="8"
                            x-data="{ inputValue: '{{ old('dni') }}' }"
                            x-model="inputValue"
                            @input="inputValue = inputValue.replace(/[^0-9]/g, '').substring(0,8)"
                            class="block w-full pl-12 pr-4 py-4 border rounded-2xl text-gray-900 bg-gray-50/50 hover:bg-gray-50 focus:bg-white focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-gore-red transition-all shadow-sm font-semibold text-base" 
                            :class="{'border-red-400': showErrorAlert, 'border-gray-200': !showErrorAlert}"
                            name="dni" required autocomplete="dni" autofocus placeholder="Ej: 71475177">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2 ml-1">
                        <label for="password" class="block text-sm font-bold text-gray-700">Contraseña de Acceso</label>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-gore-red transition-colors">
                            <i class="ph-fill ph-lock-key text-xl"></i>
                        </div>
                        <input id="password" type="password" 
                            class="block w-full pl-12 pr-4 py-4 border rounded-2xl text-gray-900 bg-gray-50/50 hover:bg-gray-50 focus:bg-white focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-gore-red transition-all shadow-sm font-mono tracking-widest text-lg" 
                            :class="{'border-red-400': showErrorAlert, 'border-gray-200': !showErrorAlert}"
                            name="password" required autocomplete="current-password" placeholder="••••••••">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2 ml-1 mt-6">
                        <label for="captcha" class="block text-sm font-bold text-gray-700">Código de Seguridad</label>
                        <span class="inline-flex items-center px-3 py-1 rounded-lg text-lg font-black bg-gray-100 text-gray-800 border-2 border-dashed border-gray-300 tracking-[0.2em] shadow-inner select-none">{{ $captcha ?? session('login_captcha') }}</span>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-gore-red transition-colors">
                            <i class="ph-fill ph-shield-check text-xl"></i>
                        </div>
                        <input id="captcha" type="text" 
                            inputmode="numeric"
                            maxlength="4"
                            class="block w-full pl-12 pr-4 py-4 border rounded-2xl text-gray-900 bg-gray-50/50 hover:bg-gray-50 focus:bg-white focus:outline-none focus:ring-4 focus:ring-red-500/10 focus:border-gore-red transition-all shadow-sm font-mono tracking-widest text-lg" 
                            :class="{'border-red-400': showErrorAlert, 'border-gray-200': !showErrorAlert}"
                            name="captcha" required placeholder="Escribe el código superior">
                    </div>
                </div>

                <div class="pt-8">
                    <button type="submit" 
                            class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-2xl shadow-lg shadow-red-500/25 text-base font-bold text-white bg-gore-red hover:bg-[#8A202F] focus:outline-none focus:ring-4 focus:ring-red-500/30 transition-all transform hover:-translate-y-1 relative overflow-hidden group"
                            :class="{ 'opacity-80 cursor-not-allowed': isSubmitting }"
                            :disabled="isSubmitting">
                        
                        <!-- Static Text -->
                        <span x-show="!isSubmitting" class="flex items-center">
                            Ingresar a mi Cuenta <i class="ph-bold ph-arrow-right ml-2 text-xl transition-transform group-hover:translate-x-1.5"></i>
                        </span>
                        
                        <!-- Loading Text / Spinner -->
                        <span x-show="isSubmitting" class="flex items-center" style="display: none;">
                            <i class="ph-bold ph-spinner animate-spin mr-2 text-2xl"></i> Validando...
                        </span>
                    </button>
                </div>
            </form>

            <div class="mt-10 pt-6 border-t border-gray-100 flex items-center justify-center md:justify-start">
                <i class="ph-fill ph-shield-check text-green-500 mr-2 text-xl"></i>
                <p class="text-xs text-gray-500 font-semibold tracking-wide uppercase">&copy; {{ date('Y') }} OTI - Plataforma Segura</p>
            </div>
            
        </div>
    </div>
</div>
@endsection
