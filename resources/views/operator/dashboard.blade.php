@extends('layouts.app')

@section('title', 'Panel Operador')
@section('page_title', 'Panel Operador')

@section('content')
<div>
    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-eyebrow"><i class="ph-fill ph-headset"></i> OTI · Operador</div>
            <h2 class="page-title"><i class="ph-fill ph-headset"></i> Panel de Operador</h2>
            <p class="page-subtitle">Búsqueda rápida y gestión de préstamos de radios</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('operator.massive.prestamo') }}" class="btn btn-dark">
                <i class="ph-bold ph-stack"></i> Préstamo Masivo
            </a>
        </div>
    </div>

    {{-- Search --}}
    <div class="section-card" style="margin-bottom:16px;">
        <div class="section-header">
            <div class="section-icon red"><i class="ph-fill ph-magnifying-glass"></i></div>
            <div>
                <p class="section-title">Búsqueda de Equipos</p>
                <p class="section-sub">Busca por número de serie o código patrimonial</p>
            </div>
        </div>
        <div class="section-body">
            <form action="{{ route('operator.search') }}" method="POST">
                @csrf
                <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                    <div class="search-wrap" style="flex:1; min-width:220px;">
                        <i class="ph ph-magnifying-glass"></i>
                        <input type="text" name="query"
                               value="{{ $query ?? '' }}"
                               class="search-input"
                               placeholder="Nro. de serie o código patrimonial…"
                               required>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="ph ph-magnifying-glass"></i> Buscar
                    </button>
                    @if(isset($query))
                        <a href="{{ route('operator.dashboard') }}" class="btn btn-ghost">
                            <i class="ph-bold ph-x"></i> Limpiar
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon gray"><i class="ph-fill ph-table"></i></div>
            <div>
                <p class="section-title">Resultados de Inventario</p>
                <p class="section-sub">
                    @if(isset($query)) Mostrando resultados para "{{ $query }}"
                    @else Equipos disponibles para gestión
                    @endif
                </p>
            </div>
        </div>
        <div style="overflow-x:auto; border-top:1px solid #f3f4f6;">
            <table class="sc-table">
                <thead>
                    <tr>
                        <th>Nro Serie / Cód</th>
                        <th>Modelo</th>
                        <th>Ubicación Actual</th>
                        <th class="hide-mobile">Responsable</th>
                        <th style="text-align:center;">Estado</th>
                        <th style="text-align:right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($radios as $radio)
                    <tr>
                        <td>
                            <p class="td-mono">{{ $radio->nro_serie }}</p>
                            <p class="td-secondary">{{ $radio->cod_patrimonial ?? 'Sin código' }}</p>
                        </td>
                        <td>
                            <p class="td-primary">{{ $radio->modelo }}</p>
                            <p class="td-secondary">{{ $radio->marca }}</p>
                        </td>
                        <td>
                            @if($radio->area)
                                <p class="td-primary" style="font-size:13px;">{{ $radio->area->nombre }}</p>
                                <span class="badge {{ $radio->area->es_interna ? 'badge-indigo' : 'badge-orange' }}" style="margin-top:4px;">
                                    {{ $radio->area->es_interna ? 'Interna' : 'Externa' }}
                                </span>
                            @else
                                <span style="color:#d1d5db; font-size:12px; font-style:italic;">No asignada</span>
                            @endif
                        </td>
                        <td class="hide-mobile" style="font-size:12.5px; color:#6b7280;">
                            {{ $radio->responsable ? $radio->responsable->nombres . ' ' . $radio->responsable->apellidos : '—' }}
                        </td>
                        <td style="text-align:center;">
                            @php
                                $opBadge = match($radio->estado_operativo) {
                                    'Operativo' => 'badge-green',
                                    'Regular'   => 'badge-amber',
                                    default     => 'badge-red',
                                };
                            @endphp
                            <span class="badge {{ $opBadge }} badge-pill">{{ $radio->estado_operativo }}</span>
                        </td>
                        <td>
                            @php
                                $hasActiveLoan = $radio->movimientos()
                                    ->where('tipo_movimiento', 'prestamo')
                                    ->latest('id')
                                    ->first();

                                $faltaGuia = false;
                                if ($hasActiveLoan) {
                                    $docs = $hasActiveLoan->documentos()->pluck('tipo_documento')->toArray();
                                    if ($hasActiveLoan->transaccion_id) {
                                        $docs = $hasActiveLoan->transaccion->documentos()->pluck('tipo_documento')->toArray();
                                    }
                                    $faltaGuia = in_array('acta', $docs) && !in_array('guia', $docs);
                                }
                            @endphp
                            <div class="td-actions" style="justify-content:flex-end;">
                                @if($faltaGuia)
                                    <span class="badge badge-amber" title="Falta Guía regularizadora">
                                        <i class="ph-fill ph-warning"></i> Falta Guía
                                    </span>
                                @endif

                                @if($radio->ubicacion_fisica === 'EN_PATRIMONIO')
                                    <span class="btn btn-ghost btn-sm" style="color:#9ca3af; cursor:not-allowed;" title="Radio en Patrimonio">
                                        <i class="ph ph-lock"></i> Bloqueado
                                    </span>
                                @else
                                    <a href="{{ route('operator.loan.create', $radio->id) }}"
                                       class="btn btn-sm" style="background:var(--red-dim); color:var(--red); border:1.5px solid rgba(192,21,42,.2);"
                                       title="Iniciar Préstamo">
                                        <i class="ph ph-handshake"></i> Prestar
                                    </a>
                                @endif

                                @if($hasActiveLoan)
                                    <a href="{{ route('operator.loan.documents', $radio->id) }}"
                                       class="btn btn-sm" style="background:rgba(245,158,11,.08); color:#d97706; border:1.5px solid rgba(245,158,11,.2);"
                                       title="Gestionar Documentos">
                                        <i class="ph ph-files"></i> <span class="hide-mobile">Docs</span>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="{{ isset($query) ? 'ph-bold ph-magnifying-glass' : 'ph-bold ph-radio' }}"></i>
                                </div>
                                <p class="empty-title">
                                    @if(isset($query)) Sin resultados para "{{ $query }}"
                                    @else No hay radios registradas
                                    @endif
                                </p>
                                <p class="empty-sub">
                                    @if(isset($query)) Verifica el número de serie o código patrimonial
                                    @else Contacta al administrador para registrar equipos
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
