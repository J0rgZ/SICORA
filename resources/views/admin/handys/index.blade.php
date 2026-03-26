@extends('layouts.app')

@section('title', 'Gestión de Handys')
@section('page_title', 'Handys')

@section('content')
<div x-data="{ importOpen: false }">

    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-eyebrow"><i class="ph-fill ph-walkie-talkie"></i> Módulo · Handys</div>
            <h2 class="page-title"><i class="ph-fill ph-walkie-talkie"></i> Gestión de Handys</h2>
            <p class="page-subtitle">Panel de control de radios de comunicación del parque OTI</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.export') }}" class="btn btn-ghost">
                <i class="ph-bold ph-download-simple"></i> Exportar
            </a>
            <button type="button" class="btn btn-indigo" @click="importOpen = true">
                <i class="ph-bold ph-upload-simple"></i> Importar
            </button>
            <a href="{{ route('admin.inventory.create') }}" class="btn btn-primary">
                <i class="ph-bold ph-plus"></i> Registrar Handy
            </a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="stats-row" style="margin-bottom:20px;">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="ph-fill ph-walkie-talkie"></i></div>
            <div>
                <p class="stat-label">Total Handys</p>
                <p class="stat-val">{{ $totalRadios ?? 0 }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="ph-fill ph-cell-signal-full"></i></div>
            <div>
                <p class="stat-label">Operativos</p>
                <p class="stat-val">{{ $operativos ?? 0 }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon indigo"><i class="ph-fill ph-handshake"></i></div>
            <div>
                <p class="stat-label">En Préstamo</p>
                <p class="stat-val">{{ $enPrestamo ?? 0 }}</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="ph-fill ph-wrench"></i></div>
            <div>
                <p class="stat-label">No Operativos</p>
                <p class="stat-val">{{ $malogrados ?? 0 }}</p>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-card-standalone">
        <div style="overflow-x:auto;">
            <table class="sc-table">
                <thead>
                    <tr>
                        <th>Nro Serie / Cód</th>
                        <th>Modelo / Marca</th>
                        <th class="hide-mobile">Proyecto</th>
                        <th>Ubicación / Área</th>
                        <th class="hide-mobile">Responsable</th>
                        <th style="text-align:center;">Control</th>
                        <th style="text-align:center;" class="hide-mobile">Accesorios</th>
                        <th style="text-align:right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($radios as $radio)
                    <tr>
                        <td>
                            <p class="td-mono">{{ $radio->nro_serie }}</p>
                            <p class="td-secondary">{{ $radio->cod_patrimonial ?? 'Sin cód.' }}</p>
                        </td>
                        <td>
                            <p class="td-primary">{{ $radio->modelo }}</p>
                            <p class="td-secondary">{{ $radio->marca }}</p>
                        </td>
                        <td class="hide-mobile" style="color:#6b7280; font-size:12.5px;">
                            {{ $radio->proyecto_origen ?? '—' }}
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
                                $ctrlBadge = match($radio->estado_control ?? 'En OTI') {
                                    'En OTI'        => 'badge-blue',
                                    'Prestado'      => 'badge-amber',
                                    'Asignado'      => 'badge-violet',
                                    'En Patrimonio' => 'badge-gray',
                                    default         => 'badge-gray',
                                };
                                $opColor = match($radio->estado_operativo) {
                                    'Operativo' => '#059669',
                                    'Regular'   => '#d97706',
                                    default     => '#C0152A',
                                };
                            @endphp
                            <span class="badge {{ $ctrlBadge }} badge-pill" style="font-size:9.5px;">
                                {{ $radio->estado_control ?? 'En OTI' }}
                            </span>
                            <p style="font-size:10.5px; color:{{ $opColor }}; font-weight:700; margin-top:4px;">
                                {{ $radio->estado_operativo }}
                            </p>
                        </td>
                        <td style="text-align:center;" class="hide-mobile">
                            <div style="display:flex; align-items:center; justify-content:center; gap:4px; flex-wrap:wrap;">
                                @foreach([
                                    ['field' => 'inc_bateria',      'icon' => 'ph-battery-full',  'label' => 'Bat'],
                                    ['field' => 'inc_antena',       'icon' => 'ph-broadcast',      'label' => 'Ant'],
                                    ['field' => 'inc_cargador',     'icon' => 'ph-plugs',          'label' => 'Car'],
                                    ['field' => 'inc_power_supply', 'icon' => 'ph-lightning',      'label' => 'PS'],
                                    ['field' => 'inc_belt_clip',    'icon' => 'ph-paperclip',      'label' => 'BC'],
                                ] as $acc)
                                <span title="{{ $acc['label'] }}"
                                      style="width:22px; height:22px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:11px;
                                             background:{{ $radio->{$acc['field']} ? 'rgba(5,150,105,.1)' : 'rgba(192,21,42,.07)' }};
                                             color:{{ $radio->{$acc['field']} ? '#059669' : '#9ca3af' }}; opacity:{{ $radio->{$acc['field']} ? '1' : '.6' }}">
                                    <i class="ph-fill {{ $acc['icon'] }}"></i>
                                </span>
                                @endforeach
                            </div>
                        </td>
                        <td style="text-align:right;">
                            <a href="{{ route('admin.inventory.documents', $radio->id) }}"
                               class="btn btn-ghost btn-sm">
                                <i class="ph ph-clock-counter-clockwise"></i>
                                <span class="hide-mobile">Historial</span>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="ph-bold ph-walkie-talkie"></i></div>
                                <p class="empty-title">No hay handys registrados</p>
                                <p class="empty-sub">Agrega el primer equipo o importa un archivo Excel.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($radios->hasPages())
        <div class="pagination-wrap">
            {{ $radios->links('pagination::tailwind') }}
        </div>
        @endif
    </div>

    {{-- Import Modal --}}
    <div class="modal-backdrop" x-show="importOpen" x-cloak @click.self="importOpen = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="modal-panel" @click.stop>
            <div class="modal-header">
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="modal-icon green"><i class="ph-fill ph-file-xls"></i></div>
                    <div>
                        <p class="modal-title">Importar Inventario</p>
                        <p class="modal-sub">Sube un archivo Excel o CSV</p>
                    </div>
                </div>
                <button class="modal-close" @click="importOpen = false"><i class="ph-bold ph-x"></i></button>
            </div>
            <div class="modal-body">
                <p style="font-size:12.5px; color:#6b7280; margin-bottom:16px; line-height:1.6;">
                    Columnas requeridas:<br>
                    <code style="background:#f3f4f6; padding:3px 8px; border-radius:6px; font-family:'DM Mono',monospace; font-size:11.5px; color:var(--red);">
                        nro_serie, cod_patrimonial, marca, modelo, estado_operativo
                    </code>
                </p>
                <form action="{{ route('admin.import') }}" method="POST" enctype="multipart/form-data" id="invImportForm">
                    @csrf
                    <div class="file-drop">
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" required>
                        <i class="ph-bold ph-cloud-arrow-up file-drop-icon"></i>
                        <p class="file-drop-title">Arrastra tu archivo o haz click</p>
                        <p class="file-drop-hint">XLSX, XLS, CSV · máx. 10 MB</p>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" @click="importOpen = false">Cancelar</button>
                <button type="submit" form="invImportForm" class="btn btn-emerald">
                    <i class="ph-bold ph-upload-simple"></i> Importar
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
