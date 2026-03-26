@extends('layouts.app')

@section('title', 'Mi Panel')
@section('page_title', 'Mi Panel')

@section('content')
<div>
    {{-- Welcome Banner --}}
    <div class="hero-banner-card" style="margin-bottom:20px;">
        <div class="orb-1"></div>
        <div class="orb-2"></div>
        <div class="grid-overlay"></div>
        <div class="content" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px;">
            <div>
                <p class="hero-eyebrow">Panel de Usuario</p>
                <h2 class="hero-title">Hola, {{ auth()->user()->nombres }} 👋</h2>
                <p class="hero-sub">
                    {{ auth()->user()->cargo ?? 'Usuario del Sistema' }} ·
                    Aquí puedes ver tus equipos asignados e historial de movimientos.
                </p>
            </div>
            <a href="{{ route('profile.settings') }}"
               style="border:1.5px solid rgba(255,255,255,.25); background:rgba(255,255,255,.1); color:#fff; display:inline-flex; align-items:center; gap:7px; padding:9px 18px; border-radius:9px; font-size:13px; font-weight:700; text-decoration:none; transition:background .2s;"
               onmouseenter="this.style.background='rgba(255,255,255,.2)'"
               onmouseleave="this.style.background='rgba(255,255,255,.1)'">
                <i class="ph-fill ph-user-circle-gear" style="font-size:17px;"></i> Mi Perfil
            </a>
        </div>
    </div>

    {{-- Radios Asignadas --}}
    <div style="margin-bottom:6px; display:flex; align-items:center; gap:8px;">
        <i class="ph-fill ph-broadcast" style="color:#3b82f6; font-size:19px;"></i>
        <h3 style="font-size:15px; font-weight:800; color:#111827;">Tus Equipos Asignados</h3>
    </div>
    <p class="page-subtitle" style="margin-bottom:16px; margin-left:0;">Radios bajo tu custodia oficial</p>

    @if($radiosAsignadas->count() > 0)
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:24px;">
        @foreach($radiosAsignadas as $radio)
        <div class="section-card" style="position:relative; overflow:visible;">
            <span class="badge badge-green badge-pill"
                  style="position:absolute; top:14px; right:14px; font-size:9px; padding:3px 9px;">
                <i class="ph-fill ph-check-circle"></i> Asignado
            </span>
            <div style="padding:16px 18px;">
                <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px;">
                    <div class="stat-icon blue" style="width:44px; height:44px; border-radius:12px; font-size:22px;">
                        <i class="ph-fill ph-radio"></i>
                    </div>
                    <div>
                        <p class="td-primary">{{ $radio->marca }}</p>
                        <p class="td-secondary">{{ $radio->modelo }}</p>
                    </div>
                </div>
                <div style="border-top:1px solid #f3f4f6; padding-top:12px; display:flex; flex-direction:column; gap:7px;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:11.5px; color:#6b7280; font-weight:600;">N° Serie</span>
                        <span class="td-mono" style="font-size:13px;">{{ $radio->nro_serie }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:11.5px; color:#6b7280; font-weight:600;">Cód. Patrim.</span>
                        <span style="font-size:12.5px; color:#374151; font-weight:500;">{{ $radio->cod_patrimonial ?? 'S/C' }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="font-size:11.5px; color:#6b7280; font-weight:600;">Estado</span>
                        @php
                            $opBadge = match($radio->estado_operativo) {
                                'Operativo' => 'badge-green',
                                'Regular'   => 'badge-amber',
                                default     => 'badge-red',
                            };
                        @endphp
                        <span class="badge {{ $opBadge }}" style="font-size:9.5px; padding:2px 8px;">{{ $radio->estado_operativo }}</span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="section-card" style="margin-bottom:24px;">
        <div class="empty-state">
            <div class="empty-icon"><i class="ph-bold ph-tray"></i></div>
            <p class="empty-title">Sin equipos asignados</p>
            <p class="empty-sub">No tienes ninguna radio bajo tu custodia oficial en este momento.</p>
        </div>
    </div>
    @endif

    {{-- Historial --}}
    <div style="margin-bottom:6px; display:flex; align-items:center; gap:8px;">
        <i class="ph-fill ph-clock-counter-clockwise" style="color:var(--red); font-size:19px;"></i>
        <h3 style="font-size:15px; font-weight:800; color:#111827;">Historial de Movimientos</h3>
    </div>
    <p class="page-subtitle" style="margin-bottom:16px;">Préstamos y devoluciones relacionados a ti</p>

    <div class="table-card-standalone">
        <div style="overflow-x:auto;">
            <table class="sc-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Equipo</th>
                        <th>Proceso</th>
                        <th class="hide-mobile">Flujo</th>
                        <th style="text-align:right;">Archivos</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movimientos as $mov)
                    <tr>
                        <td>
                            <p class="td-primary" style="font-size:13px;">{{ $mov->fecha_movimiento->format('d/m/Y') }}</p>
                            <p class="td-secondary" style="font-family:'DM Mono',monospace;">{{ $mov->fecha_movimiento->format('H:i') }}</p>
                        </td>
                        <td>
                            <p class="td-primary">{{ $mov->radio->marca }} {{ $mov->radio->modelo }}</p>
                            <p class="td-secondary">{{ $mov->radio->nro_serie }}</p>
                        </td>
                        <td>
                            @php
                                $movBadge = match($mov->tipo_movimiento) {
                                    'prestamo'   => 'badge-indigo',
                                    'devolucion' => 'badge-green',
                                    'guia'       => 'badge-amber',
                                    default      => 'badge-gray',
                                };
                            @endphp
                            <span class="badge {{ $movBadge }}">{{ $mov->tipo_movimiento }}</span>
                        </td>
                        <td class="hide-mobile">
                            <div style="display:flex; align-items:center; gap:6px; font-size:12.5px;">
                                <span style="color:#6b7280;">{{ $mov->origen ? explode(' ', $mov->origen->nombres)[0] : 'Almacén' }}</span>
                                <i class="ph-bold ph-arrow-right" style="color:#d1d5db; font-size:13px;"></i>
                                <span style="font-weight:700; color:{{ $mov->usuario_destino_id === auth()->id() ? '#2563eb' : '#111827' }};">
                                    {{ explode(' ', $mov->destino->nombres)[0] }}
                                </span>
                            </div>
                        </td>
                        <td style="text-align:right;">
                            @if($mov->documentos && $mov->documentos->count() > 0)
                                <div style="display:flex; flex-direction:column; gap:5px; align-items:flex-end;">
                                    @foreach($mov->documentos as $doc)
                                        @if($doc->ruta_pdf_escaneado)
                                            <a href="{{ Storage::url($doc->ruta_pdf_escaneado) }}" target="_blank"
                                               class="btn btn-ghost btn-sm">
                                                <i class="ph-fill ph-download-simple"></i> {{ strtoupper($doc->tipo_documento) }}
                                            </a>
                                        @else
                                            <span class="btn btn-ghost btn-sm" style="color:#9ca3af; cursor:not-allowed;">
                                                <i class="ph-bold ph-hourglass-high"></i> {{ substr($doc->tipo_documento,0,4) }} (P)
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <span style="font-size:11.5px; color:#d1d5db; font-style:italic;">N/A</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="ph ph-clock-counter-clockwise"></i></div>
                                <p class="empty-title">Sin historial de movimientos</p>
                                <p class="empty-sub">No existen préstamos o devoluciones registrados a tu nombre.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($movimientos->hasPages())
        <div class="pagination-wrap">
            {{ $movimientos->links('vendor.pagination.tailwind') }}
        </div>
        @endif
    </div>

</div>

<style>
@media (max-width:760px) {
    div[style*="grid-template-columns:repeat(3,1fr)"] { grid-template-columns: 1fr !important; }
}
</style>

@endsection
