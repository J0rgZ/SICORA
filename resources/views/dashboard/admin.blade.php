@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')

@section('content')

{{-- Welcome Banner --}}
<div class="hero-banner-card" style="margin-bottom:20px;">
    <div class="orb-1"></div>
    <div class="orb-2"></div>
    <div class="grid-overlay"></div>
    <div class="content">
        <p class="hero-eyebrow">Panel de Control · Administrador</p>
        <h2 class="hero-title">Bienvenido, {{ auth()->user()->nombres }} 👋</h2>
        <p class="hero-sub">
            Hoy es {{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}.
            Revisa el estado actual del inventario y los últimos movimientos del sistema.
        </p>
    </div>
</div>

{{-- Stats Grid --}}
<div class="stats-row cols-6" style="margin-bottom:20px;">
    @php
        $stats = [
            ['label' => 'Total Radios', 'value' => $totalRadios,    'icon' => 'ph-radio',              'color' => 'blue'],
            ['label' => 'Operativos',   'value' => $operativos,     'icon' => 'ph-cell-signal-full',   'color' => 'green'],
            ['label' => 'En Préstamo',  'value' => $enPrestamo,     'icon' => 'ph-swap',               'color' => 'indigo'],
            ['label' => 'No Operati.',  'value' => $malogrados,     'icon' => 'ph-warning-circle',     'color' => 'orange'],
            ['label' => 'Usuarios',     'value' => $totalUsuarios,  'icon' => 'ph-users-three',        'color' => 'violet'],
            ['label' => 'Áreas',        'value' => $totalAreas,     'icon' => 'ph-buildings',          'color' => 'sky'],
        ];
    @endphp

    @foreach($stats as $stat)
    <div class="stat-card-v">
        <div class="stat-icon {{ $stat['color'] }}">
            <i class="ph-fill {{ $stat['icon'] }}"></i>
        </div>
        <div>
            <p class="stat-label">{{ $stat['label'] }}</p>
            <p class="stat-val">{{ $stat['value'] }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- Quick Access --}}
<div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:20px;">
    <a href="{{ route('admin.inventory') }}" class="quick-link" style="--hover-c:#C0152A">
        <div class="quick-link-icon" style="background:rgba(192,21,42,.1); color:var(--red);">
            <i class="ph-fill ph-radio"></i>
        </div>
        <div>
            <p class="quick-link-title">Inventario de Radios</p>
            <p class="quick-link-sub">Gestionar equipos registrados</p>
        </div>
        <i class="ph ph-arrow-right quick-link-arrow"></i>
    </a>

    <a href="{{ route('admin.users.index') }}" class="quick-link">
        <div class="quick-link-icon" style="background:rgba(59,130,246,.1); color:#3b82f6;">
            <i class="ph-fill ph-users-three"></i>
        </div>
        <div>
            <p class="quick-link-title">Gestión de Usuarios</p>
            <p class="quick-link-sub">Alta, baja y roles de acceso</p>
        </div>
        <i class="ph ph-arrow-right quick-link-arrow"></i>
    </a>

    <a href="{{ route('admin.areas.index') }}" class="quick-link">
        <div class="quick-link-icon" style="background:rgba(79,70,229,.1); color:#4f46e5;">
            <i class="ph-fill ph-buildings"></i>
        </div>
        <div>
            <p class="quick-link-title">Áreas y Dependencias</p>
            <p class="quick-link-sub">Registrar gerencias y oficinas</p>
        </div>
        <i class="ph ph-arrow-right quick-link-arrow"></i>
    </a>
</div>



{{-- Recent Loans --}}
<div class="section-card">
    <div class="section-header" style="justify-content:space-between;">
        <div style="display:flex; align-items:center; gap:10px;">
            <div class="section-icon red"><i class="ph-fill ph-clock-counter-clockwise"></i></div>
            <div>
                <p class="section-title">Préstamos Recientes</p>
                <p class="section-sub">Últimos 5 movimientos registrados</p>
            </div>
        </div>
        <a href="{{ route('admin.inventory') }}" class="btn btn-ghost btn-sm">
            Ver todos <i class="ph ph-arrow-right"></i>
        </a>
    </div>

    @forelse($prestamosRecientes as $mov)
    <div style="display:flex; align-items:center; gap:14px; padding:14px 20px; border-bottom:1px solid #f3f4f6; transition:background var(--trans);"
         onmouseenter="this.style.background='rgba(192,21,42,.03)'"
         onmouseleave="this.style.background=''">
        <div class="stat-icon indigo" style="width:38px; height:38px; border-radius:10px; flex-shrink:0;">
            <i class="ph-fill ph-radio"></i>
        </div>
        <div style="flex:1; min-width:0;">
            <p class="td-primary" style="font-size:13.5px;">{{ $mov->radio->marca }} {{ $mov->radio->modelo }}</p>
            <p class="td-secondary">
                Destino: <strong style="color:#374151;">{{ $mov->destino?->nombres }}</strong>
                @if($mov->areaDestino) · {{ $mov->areaDestino->nombre }} @endif
            </p>
        </div>
        <div style="text-align:right; flex-shrink:0;">
            <p style="font-size:11.5px; color:#9ca3af; font-family:'DM Mono',monospace;">
                {{ $mov->fecha_movimiento->format('d/m/Y') }}
            </p>
            <span class="badge badge-indigo badge-pill" style="margin-top:4px;">
                {{ $mov->tipo_movimiento }}
            </span>
        </div>
    </div>
    @empty
    <div class="empty-state">
        <div class="empty-icon"><i class="ph ph-clock"></i></div>
        <p class="empty-title">Sin movimientos recientes</p>
        <p class="empty-sub">Cuando se registren préstamos aparecerán aquí.</p>
    </div>
    @endforelse
</div>

@endsection
