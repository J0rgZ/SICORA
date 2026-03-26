@extends('layouts.app')

@section('title', 'Historial del Handy')
@section('page_title', 'Historial del Handy')

@section('content')
<div>
    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-eyebrow"><i class="ph-fill ph-walkie-talkie"></i> Módulo · Handys</div>
            <h2 class="page-title">
                <i class="ph-fill ph-clock-counter-clockwise"></i> Historial y Documentos
            </h2>
            <div style="display:flex; align-items:center; gap:8px; margin-top:6px;">
                <span class="badge badge-gray">{{ $radio->marca }} {{ $radio->modelo }}</span>
                <span class="td-mono" style="font-size:14px; color:var(--red);">{{ $radio->nro_serie }}</span>
                @if($radio->cod_patrimonial)
                    <span style="font-size:12px; color:#9ca3af;">· {{ $radio->cod_patrimonial }}</span>
                @endif
            </div>
        </div>
        <a href="{{ route('admin.inventory') }}" class="btn btn-ghost">
            <i class="ph ph-arrow-left"></i> Volver
        </a>
    </div>

    {{-- Estado actual del handy --}}
    <div class="stats-row" style="grid-template-columns:repeat(3,1fr); margin-bottom:20px;">
        <div class="stat-card">
            <div class="stat-icon {{ match($radio->estado_operativo) { 'Operativo'=>'green', 'Regular'=>'amber', default=>'red' } }}">
                <i class="ph-fill ph-cell-signal-full"></i>
            </div>
            <div>
                <p class="stat-label">Estado Op.</p>
                <p class="stat-val" style="font-size:15px; line-height:1.2;">{{ $radio->estado_operativo }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon indigo"><i class="ph-fill ph-map-pin"></i></div>
            <div>
                <p class="stat-label">Ubicación Actual</p>
                <p class="stat-val" style="font-size:13px; line-height:1.3; font-family:'DM Sans',sans-serif;">
                    {{ $radio->area->nombre ?? 'No asignado' }}
                </p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue"><i class="ph-fill ph-user"></i></div>
            <div>
                <p class="stat-label">Responsable</p>
                <p class="stat-val" style="font-size:13px; line-height:1.3; font-family:'DM Sans',sans-serif;">
                    {{ $radio->responsable ? $radio->responsable->nombres . ' ' . $radio->responsable->apellidos : 'Sin asignar' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Tabla de movimientos --}}
    <div class="table-card-standalone">
        <div style="padding:16px 20px; border-bottom:1px solid #f3f4f6; display:flex; align-items:center; gap:10px;">
            <div class="section-icon red" style="flex-shrink:0;"><i class="ph-fill ph-list-bullets"></i></div>
            <div>
                <p class="section-title">Registro de Movimientos</p>
                <p class="section-sub">Ciclo de vida completo del equipo — préstamos, devoluciones y documentos</p>
            </div>
        </div>
        <div style="overflow-x:auto;">
            <table class="sc-table">
                <thead>
                    <tr>
                        <th>Fecha / Hora</th>
                        <th>Tipo</th>
                        <th>Origen</th>
                        <th>Destino / Área</th>
                        <th class="hide-mobile">Operador</th>
                        <th style="text-align:right;">Documentos</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($radio->movimientos as $mov)
                    <tr>
                        <td>
                            <p class="td-primary" style="font-size:13px;">{{ $mov->fecha_movimiento->format('d/m/Y') }}</p>
                            <p class="td-secondary" style="font-family:'DM Mono',monospace;">{{ $mov->fecha_movimiento->format('H:i') }}</p>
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
                        <td>
                            @if($mov->origen)
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <div style="width:26px; height:26px; border-radius:50%; background:#f3f4f6; color:#6b7280; display:flex; align-items:center; justify-content:center; font-size:10px; font-weight:700; flex-shrink:0;">
                                        {{ substr($mov->origen->nombres,0,1) }}
                                    </div>
                                    <span style="font-size:12.5px; color:#374151; font-weight:500;">{{ $mov->origen->nombres }} {{ $mov->origen->apellidos }}</span>
                                </div>
                            @else
                                <span style="font-size:12px; color:#9ca3af; font-style:italic; display:flex; align-items:center; gap:5px;">
                                    <i class="ph-fill ph-warehouse"></i> Almacén OTI
                                </span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                                <div style="width:26px; height:26px; border-radius:50%; background:var(--red-dim); color:var(--red); display:flex; align-items:center; justify-content:center; font-size:10px; font-weight:700; flex-shrink:0;">
                                    {{ substr($mov->destino->nombres,0,1) }}
                                </div>
                                <p class="td-primary" style="font-size:12.5px;">{{ $mov->destino->nombres }} {{ $mov->destino->apellidos }}</p>
                            </div>
                            @if($mov->areaDestino)
                                <span class="badge badge-gray" style="font-size:9.5px; margin-left:34px;">{{ $mov->areaDestino->nombre }}</span>
                            @endif
                        </td>
                        <td class="hide-mobile" style="font-size:12.5px; color:#6b7280;">
                            {{ $mov->operador ? $mov->operador->nombres : '—' }}
                        </td>
                        <td style="text-align:right;">
                            @if($mov->documentos && $mov->documentos->count() > 0)
                                <div style="display:flex; flex-direction:column; gap:5px; align-items:flex-end;">
                                    @foreach($mov->documentos as $doc)
                                        @if($doc->ruta_pdf_escaneado)
                                            <a href="{{ Storage::url($doc->ruta_pdf_escaneado) }}" target="_blank"
                                               class="btn btn-sm" style="background:var(--red-dim); color:var(--red); border:1.5px solid rgba(192,21,42,.2);">
                                                <i class="ph-fill ph-file-pdf"></i> {{ strtoupper($doc->tipo_documento) }}
                                            </a>
                                        @else
                                            <span class="btn btn-ghost btn-sm" style="color:#9ca3af; cursor:not-allowed;">
                                                <i class="ph-bold ph-hourglass-high"></i> {{ substr($doc->tipo_documento,0,4) }} (P)
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            @else
                                <span style="font-size:11.5px; color:#d1d5db; font-style:italic;">Sin docs</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="ph ph-clock-counter-clockwise"></i></div>
                                <p class="empty-title">Sin movimientos registrados</p>
                                <p class="empty-sub">El equipo no cuenta con historial de desplazamientos en el sistema.</p>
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
