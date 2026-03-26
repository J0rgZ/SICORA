<!DOCTYPE html>
<html lang="es" x-data="{ darkMode: localStorage.getItem('darkMode')==='1' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SICORA - @yield('title', 'Inicio')</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Vite (Tailwind + JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- AlpineJS for interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        /* Dark mode scrollbar */
        .dark ::-webkit-scrollbar-track { background: #1f2937; }
        .dark ::-webkit-scrollbar-thumb { background: #4B5563; border-radius: 4px; }
    </style>
    @stack('styles')
</head>
<body class="antialiased flex h-screen overflow-hidden transition-colors duration-300 bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100" x-data="{ sidebarOpen: true }" @keydown.escape.window="sidebarOpen = true">
    
    <!-- ============================== -->
    <!-- SIDEBAR -->
    <!-- ============================== -->
    @auth
    <aside :class="sidebarOpen ? 'w-64 xl:w-72' : 'w-16'" class="bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 transition-all duration-300 flex flex-col h-full shadow-sm z-20 flex-shrink-0">
        <!-- Logo -->
        <div class="h-16 flex items-center justify-center border-b border-gray-100 dark:border-gray-700 px-4 overflow-hidden">
            <img src="{{ asset('assets/logo.png') }}" alt="GORE Tacna" class="transition-all duration-300 object-contain" :class="sidebarOpen ? 'h-10 w-auto' : 'h-8 w-8'" onerror="this.outerHTML='<i class=\'ph-fill ph-shield-check text-gore-red text-3xl\'></i>'">
        </div>
        
        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto py-4 space-y-0.5 px-2" id="sidenav">

            @auth

            {{-- ADMIN NAV --}}
            @if(auth()->user()->rol === 'admin')
            @php
                $navItems = [
                    ['route' => 'dashboard', 'icon' => 'ph-squares-four', 'label' => 'Dashboard', 'match' => 'dashboard'],
                    ['route' => 'admin.inventory', 'icon' => 'ph-radio', 'label' => 'Radios', 'match' => 'admin.inventory*'],
                    ['route' => 'admin.users.index', 'icon' => 'ph-users', 'label' => 'Usuarios', 'match' => 'admin.users.*'],
                    ['route' => 'admin.areas.index', 'icon' => 'ph-buildings', 'label' => 'Áreas', 'match' => 'admin.areas.*'],
                    ['route' => 'profile.settings', 'icon' => 'ph-gear', 'label' => 'Configuración', 'match' => 'profile.*'],
                ];
            @endphp
            @foreach($navItems as $item)
            <a href="{{ route($item['route']) }}"
               class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-150 group"
               :class="sidebarOpen ? 'space-x-3' : 'justify-center'"
               title="{{ $item['label'] }}"
               @class([
                   'bg-gore-red text-white shadow-sm' => request()->routeIs($item['match']),
                   'text-gray-600 dark:text-gray-300 hover:bg-red-50 dark:hover:bg-gray-700 hover:text-gore-red' => !request()->routeIs($item['match']),
               ])>
                <i class="ph-fill {{ $item['icon'] }} text-xl flex-shrink-0 transition-transform group-hover:scale-110"></i>
                <span x-show="sidebarOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="font-semibold text-sm whitespace-nowrap overflow-hidden">{{ $item['label'] }}</span>
            </a>
            @endforeach
            @endif

            {{-- OPERATOR NAV --}}
            @if(auth()->user()->rol === 'operador')
            @php
                $navItems = [
                    ['route' => 'operator.dashboard', 'icon' => 'ph-headset', 'label' => 'Panel Operador', 'match' => 'operator.dashboard'],
                    ['route' => 'profile.settings', 'icon' => 'ph-gear', 'label' => 'Configuración', 'match' => 'profile.*'],
                ];
            @endphp
            @foreach($navItems as $item)
            <a href="{{ route($item['route']) }}"
               class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-150 group"
               :class="sidebarOpen ? 'space-x-3' : 'justify-center'"
               title="{{ $item['label'] }}"
               @class([
                   'bg-gore-red text-white shadow-sm' => request()->routeIs($item['match']),
                   'text-gray-600 dark:text-gray-300 hover:bg-red-50 dark:hover:bg-gray-700 hover:text-gore-red' => !request()->routeIs($item['match']),
               ])>
                <i class="ph-fill {{ $item['icon'] }} text-xl flex-shrink-0"></i>
                <span x-show="sidebarOpen" x-transition class="font-semibold text-sm whitespace-nowrap">{{ $item['label'] }}</span>
            </a>
            @endforeach
            @endif

            {{-- USER NAV --}}
            @if(auth()->user()->rol === 'usuario')
            @php
                $navItems = [
                    ['route' => 'user.dashboard', 'icon' => 'ph-radio', 'label' => 'Mis Equipos', 'match' => 'user.dashboard'],
                    ['route' => 'profile.settings', 'icon' => 'ph-gear', 'label' => 'Configuración', 'match' => 'profile.*'],
                ];
            @endphp
            @foreach($navItems as $item)
            <a href="{{ route($item['route']) }}"
               class="flex items-center px-3 py-2.5 rounded-xl transition-all duration-150 group"
               :class="sidebarOpen ? 'space-x-3' : 'justify-center'"
               title="{{ $item['label'] }}"
               @class([
                   'bg-gore-red text-white shadow-sm' => request()->routeIs($item['match']),
                   'text-gray-600 dark:text-gray-300 hover:bg-red-50 dark:hover:bg-gray-700 hover:text-gore-red' => !request()->routeIs($item['match']),
               ])>
                <i class="ph-fill {{ $item['icon'] }} text-xl flex-shrink-0"></i>
                <span x-show="sidebarOpen" x-transition class="font-semibold text-sm whitespace-nowrap">{{ $item['label'] }}</span>
            </a>
            @endforeach
            @endif

            @endauth
        </nav>
        
        <!-- Toggle Collapse Button -->
        <div class="p-3 border-t border-gray-100 dark:border-gray-700">
            <button @click="sidebarOpen = !sidebarOpen" class="flex items-center justify-center w-full py-2 text-gray-400 dark:text-gray-500 hover:text-gore-red dark:hover:text-gore-red transition-colors bg-gray-50 dark:bg-gray-700/50 hover:bg-red-50 dark:hover:bg-gray-700 rounded-xl">
                <i class="ph text-xl transition-transform" :class="sidebarOpen ? 'ph-caret-left' : 'ph-caret-right'"></i>
            </button>
        </div>
    </aside>
    @endauth

    <!-- ============================== -->
    <!-- MAIN CONTENT -->
    <!-- ============================== -->
    <div class="flex-1 flex flex-col h-full overflow-hidden w-full">
        
        @auth
        <!-- Header Bar -->
        <header class="h-16 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between px-4 sm:px-6 shadow-sm z-10 flex-shrink-0 transition-colors duration-300">
            <div class="flex items-center space-x-3">
                <!-- Mobile toggle -->
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 dark:text-gray-400 hover:text-gore-red dark:hover:text-gore-red transition-colors">
                    <i class="ph ph-list text-2xl"></i>
                </button>
                <h1 class="text-xl font-bold text-gray-800 dark:text-gray-100 tracking-tight flex items-center">
                    <i class="ph-fill ph-broadcast text-gore-red mr-2"></i> SICORA
                </h1>
            </div>
            
            <div class="flex items-center space-x-2 sm:space-x-4">
                <!-- Dark Mode Toggle -->
                <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode ? '1' : '0')"
                        class="w-9 h-9 rounded-full flex items-center justify-center text-gray-500 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors border border-gray-200 dark:border-gray-600"
                        title="Cambiar tema">
                    <i class="ph text-xl" :class="darkMode ? 'ph-sun' : 'ph-moon'"></i>
                </button>

                <!-- User info + dropdown -->
                <div class="hidden sm:flex flex-col items-end leading-tight">
                    <span class="text-sm font-bold text-gray-800 dark:text-gray-100">{{ auth()->user()->nombres }}</span>
                    <span class="text-xs text-gore-red font-semibold uppercase tracking-wider">{{ auth()->user()->rol }}</span>
                </div>
                
                <!-- Avatar Dropdown -->
                <div x-data="{ dropdownOpen: false }" class="relative">
                    <button @click="dropdownOpen = !dropdownOpen" class="w-10 h-10 rounded-full bg-red-50 dark:bg-gore-red/20 border border-red-200 dark:border-gore-red/30 flex items-center justify-center text-gore-red hover:bg-gore-red hover:text-white transition-all focus:outline-none font-black text-base uppercase">
                        {{ substr(auth()->user()->nombres, 0, 1) }}{{ substr(auth()->user()->apellidos, 0, 1) }}
                    </button>
                    
                    <div x-show="dropdownOpen" @click.away="dropdownOpen = false" x-transition x-cloak class="absolute right-0 mt-2.5 w-52 bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 py-2 z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-gray-100 dark:border-gray-700 mb-1">
                            <p class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ auth()->user()->nombres }} {{ auth()->user()->apellidos }}</p>
                            <p class="text-xs text-gore-red font-semibold uppercase tracking-wider mt-0.5">{{ auth()->user()->rol }}</p>
                        </div>
                        <a href="{{ route('profile.settings') }}" class="flex items-center px-4 py-2.5 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <i class="ph-fill ph-user-circle-gear mr-2.5 text-lg text-gray-400"></i> Mi Perfil
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="w-full m-0">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center px-4 py-2.5 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/30 transition-colors border-t border-gray-100 dark:border-gray-700 mt-1">
                                <i class="ph-fill ph-sign-out mr-2.5 text-lg"></i> Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>
        @endauth

        <!-- Page Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 dark:bg-gray-900 p-4 sm:p-6 lg:p-8 transition-colors duration-300">
            
            <!-- Global Flash Messages (auto-dismiss) -->
            @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="mb-5 flex items-center justify-between p-4 bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800 rounded-xl shadow-sm">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-emerald-100 dark:bg-emerald-900 rounded-full flex items-center justify-center">
                        <i class="ph-fill ph-check text-emerald-600 dark:text-emerald-400 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-emerald-800 dark:text-emerald-300">Operación Exitosa</p>
                        <p class="text-xs text-emerald-700 dark:text-emerald-400 font-medium mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
                <button @click="show = false" class="text-emerald-400 hover:text-emerald-600 transition-colors ml-4 flex-shrink-0">
                    <i class="ph ph-x text-xl"></i>
                </button>
            </div>
            @endif
            
            @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="mb-5 flex items-center justify-between p-4 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 rounded-xl shadow-sm">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-red-100 dark:bg-red-900 rounded-full flex items-center justify-center">
                        <i class="ph-fill ph-warning-circle text-red-600 dark:text-red-400 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-red-800 dark:text-red-300">Ha ocurrido un error</p>
                        <p class="text-xs text-red-700 dark:text-red-400 font-medium mt-0.5">{{ session('error') }}</p>
                    </div>
                </div>
                <button @click="show = false" class="text-red-400 hover:text-red-600 transition-colors ml-4 flex-shrink-0">
                    <i class="ph ph-x text-xl"></i>
                </button>
            </div>
            @endif

            @if($errors->any() && !session()->has('success') && !session()->has('error'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 7000)"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="mb-5 flex items-center justify-between p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl shadow-sm">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-amber-100 dark:bg-amber-900/60 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i class="ph-fill ph-warning text-amber-600 dark:text-amber-400 text-lg"></i>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-amber-800 dark:text-amber-300">Por favor corrija lo siguiente:</p>
                        <ul class="text-xs text-amber-700 dark:text-amber-400 font-medium mt-1 list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button @click="show = false" class="text-amber-400 hover:text-amber-600 transition-colors ml-4 flex-shrink-0">
                    <i class="ph ph-x text-xl"></i>
                </button>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
