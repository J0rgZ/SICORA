@extends('layouts.app')

@section('title', 'Gestión de Áreas')
@section('page_title', 'Gestión de Áreas')

@section('content')

<style>
    /* ========================================
       PAGE TOKENS (inherit from layout)
    ======================================== */
    :root {
        --red:       #C0152A;
        --red-deep:  #8A0F1D;
        --red-dim:   rgba(192,21,42,.09);
        --trans:     0.2s cubic-bezier(.4,0,.2,1);
        --radius:    12px;
        --radius-sm: 8px;
    }

    /* ========================================
       PAGE HEADER
    ======================================== */
    .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .page-header-left { min-width: 0; }
    .page-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: var(--red);
        margin-bottom: 6px;
    }
    .page-eyebrow i { font-size: 13px; }
    .page-title {
        font-size: 22px;
        font-weight: 800;
        color: #111827;
        letter-spacing: -.4px;
        line-height: 1.1;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dark .page-title { color: #f3f4f6; }
    .page-title i { color: var(--red); font-size: 24px; }
    .page-subtitle {
        font-size: 12.5px;
        color: #6b7280;
        margin-top: 4px;
        font-weight: 400;
    }
    .dark .page-subtitle { color: #4b5563; }

    /* ========================================
       ACTION BUTTONS
    ======================================== */
    .page-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        flex-shrink: 0;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: var(--radius-sm);
        font-size: 13px;
        font-weight: 700;
        font-family: 'DM Sans', sans-serif;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: background var(--trans), transform var(--trans), box-shadow var(--trans);
        white-space: nowrap;
    }
    .btn i { font-size: 16px; }
    .btn:hover { transform: translateY(-1px); }

    .btn-ghost {
        background: #fff;
        color: #374151;
        border: 1.5px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0,0,0,.06);
    }
    .dark .btn-ghost {
        background: #1c2130;
        color: #9ca3af;
        border-color: rgba(255,255,255,.1);
    }
    .btn-ghost:hover { background: #f9fafb; border-color: #d1d5db; }
    .dark .btn-ghost:hover { background: rgba(255,255,255,.07); }

    .btn-indigo {
        background: #4f46e5;
        color: #fff;
        box-shadow: 0 2px 8px rgba(79,70,229,.3);
    }
    .btn-indigo:hover { background: #4338ca; box-shadow: 0 4px 14px rgba(79,70,229,.4); }

    .btn-primary {
        background: var(--red);
        color: #fff;
        box-shadow: 0 2px 8px rgba(192,21,42,.3);
    }
    .btn-primary:hover { background: var(--red-deep); box-shadow: 0 4px 14px rgba(192,21,42,.4); }

    /* ========================================
       STATS ROW
    ======================================== */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media (max-width: 640px) {
        .stats-row { grid-template-columns: repeat(3, 1fr); gap: 8px; }
    }

    .stat-card {
        background: #fff;
        border: 1px solid rgba(0,0,0,.07);
        border-radius: var(--radius);
        padding: 14px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: box-shadow var(--trans);
    }
    .dark .stat-card {
        background: #141720;
        border-color: rgba(255,255,255,.07);
    }
    .stat-card:hover { box-shadow: 0 4px 16px rgba(0,0,0,.08); }

    .stat-icon {
        width: 38px; height: 38px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .stat-icon.red   { background: var(--red-dim); color: var(--red); }
    .stat-icon.indigo { background: rgba(79,70,229,.1); color: #4f46e5; }
    .stat-icon.orange { background: rgba(249,115,22,.1); color: #ea580c; }

    .stat-val {
        font-size: 20px;
        font-weight: 800;
        color: #111827;
        line-height: 1;
        font-family: 'DM Mono', monospace;
    }
    .dark .stat-val { color: #f3f4f6; }
    .stat-label {
        font-size: 11px;
        color: #6b7280;
        font-weight: 500;
        margin-top: 2px;
    }

    /* ========================================
       TOOLBAR CARD
    ======================================== */
    .toolbar-card {
        background: #fff;
        border: 1px solid rgba(0,0,0,.07);
        border-radius: var(--radius) var(--radius) 0 0;
        padding: 14px 16px;
        border-bottom: none;
    }
    .dark .toolbar-card {
        background: #141720;
        border-color: rgba(255,255,255,.07);
    }

    .search-wrap {
        position: relative;
        flex: 1;
    }
    .search-wrap i {
        position: absolute;
        left: 12px; top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 17px;
        pointer-events: none;
    }
    .search-input {
        width: 100%;
        padding: 9px 12px 9px 38px;
        border: 1.5px solid #e5e7eb;
        border-radius: var(--radius-sm);
        background: #f9fafb;
        font-size: 13.5px;
        font-family: 'DM Sans', sans-serif;
        color: #111827;
        transition: border-color var(--trans), background var(--trans), box-shadow var(--trans);
        outline: none;
    }
    .dark .search-input {
        background: #1c2130;
        border-color: rgba(255,255,255,.1);
        color: #e2e5ec;
    }
    .search-input::placeholder { color: #c4c9d4; }
    .search-input:focus {
        border-color: var(--red);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(192,21,42,.1);
    }
    .dark .search-input:focus { background: #1c2130; box-shadow: 0 0 0 3px rgba(192,21,42,.18); }

    .btn-search {
        padding: 9px 18px;
        border-radius: var(--radius-sm);
        background: #fff;
        border: 1.5px solid #e5e7eb;
        color: #374151;
        font-size: 13px;
        font-weight: 700;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        transition: all var(--trans);
        white-space: nowrap;
    }
    .dark .btn-search { background: #1c2130; border-color: rgba(255,255,255,.1); color: #9ca3af; }
    .btn-search:hover { border-color: var(--red); color: var(--red); background: var(--red-dim); }

    .btn-clear {
        padding: 9px 12px;
        border-radius: var(--radius-sm);
        background: rgba(192,21,42,.08);
        border: 1.5px solid rgba(192,21,42,.2);
        color: var(--red);
        cursor: pointer;
        text-decoration: none;
        display: inline-flex; align-items: center;
        font-size: 14px;
        transition: all var(--trans);
    }
    .btn-clear:hover { background: var(--red); color: #fff; }

    /* ========================================
       TABLE CARD
    ======================================== */
    .table-card {
        background: #fff;
        border: 1px solid rgba(0,0,0,.07);
        border-radius: 0 0 var(--radius) var(--radius);
        overflow: hidden;
    }
    .dark .table-card {
        background: #141720;
        border-color: rgba(255,255,255,.07);
    }

    table { width: 100%; border-collapse: collapse; }

    thead tr {
        background: #f9fafb;
        border-bottom: 1px solid #f3f4f6;
    }
    .dark thead tr { background: #1c2130; border-bottom-color: rgba(255,255,255,.06); }

    th {
        padding: 11px 16px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #9ca3af;
        text-align: left;
        white-space: nowrap;
    }
    .dark th { color: #4b5563; }

    tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: background var(--trans);
        animation: fadeRow .3s ease both;
    }
    .dark tbody tr { border-bottom-color: rgba(255,255,255,.05); }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: rgba(192,21,42,.03); }
    .dark tbody tr:hover { background: rgba(255,255,255,.02); }

    @keyframes fadeRow {
        from { opacity: 0; transform: translateY(4px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    tbody tr:nth-child(1)  { animation-delay: .03s; }
    tbody tr:nth-child(2)  { animation-delay: .06s; }
    tbody tr:nth-child(3)  { animation-delay: .09s; }
    tbody tr:nth-child(4)  { animation-delay: .12s; }
    tbody tr:nth-child(5)  { animation-delay: .15s; }
    tbody tr:nth-child(6)  { animation-delay: .18s; }
    tbody tr:nth-child(7)  { animation-delay: .21s; }
    tbody tr:nth-child(8)  { animation-delay: .24s; }

    td {
        padding: 13px 16px;
        font-size: 13px;
        color: #374151;
        vertical-align: middle;
    }
    .dark td { color: #9ca3af; }

    /* Area name cell */
    .area-name {
        font-weight: 700;
        color: #111827;
        font-size: 13.5px;
    }
    .dark .area-name { color: #e2e5ec; }

    /* Type badges */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .5px;
        text-transform: uppercase;
    }
    .badge i { font-size: 12px; }
    .badge-interna {
        background: rgba(79,70,229,.09);
        color: #4338ca;
        border: 1px solid rgba(79,70,229,.18);
    }
    .dark .badge-interna { color: #818cf8; border-color: rgba(129,140,248,.2); }
    .badge-externa {
        background: rgba(234,88,12,.09);
        color: #c2410c;
        border: 1px solid rgba(234,88,12,.18);
    }
    .dark .badge-externa { color: #fb923c; border-color: rgba(251,146,60,.2); }

    /* Contact info */
    .contact-line {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        color: #6b7280;
        font-weight: 500;
        line-height: 1;
        margin-bottom: 4px;
    }
    .contact-line:last-child { margin-bottom: 0; }
    .contact-line i { font-size: 13px; color: #9ca3af; flex-shrink: 0; }
    .dark .contact-line { color: #6b7280; }

    /* Doc pills */
    .doc-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 8px;
        border-radius: 5px;
        font-size: 10.5px;
        font-weight: 600;
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        color: #6b7280;
        margin-bottom: 4px;
        margin-right: 4px;
    }
    .doc-pill:last-child { margin-right: 0; margin-bottom: 0; }
    .dark .doc-pill { background: rgba(255,255,255,.05); border-color: rgba(255,255,255,.08); }
    .doc-pill i { font-size: 13px; }

    /* Action buttons */
    .action-btn {
        width: 32px; height: 32px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 8px;
        border: 1.5px solid transparent;
        background: transparent;
        cursor: pointer;
        color: #9ca3af;
        font-size: 16px;
        text-decoration: none;
        transition: all var(--trans);
    }
    .action-btn.edit:hover {
        color: #4338ca;
        background: rgba(79,70,229,.08);
        border-color: rgba(79,70,229,.2);
    }
    .action-btn.delete:hover {
        color: var(--red);
        background: var(--red-dim);
        border-color: rgba(192,21,42,.2);
    }

    /* Empty state */
    .empty-state {
        padding: 56px 24px;
        text-align: center;
    }
    .empty-icon {
        width: 64px; height: 64px;
        border-radius: 16px;
        background: #f3f4f6;
        display: inline-flex; align-items: center; justify-content: center;
        margin-bottom: 14px;
        border: 1px solid #e5e7eb;
    }
    .dark .empty-icon { background: rgba(255,255,255,.05); border-color: rgba(255,255,255,.08); }
    .empty-icon i { font-size: 32px; color: #9ca3af; }
    .empty-title {
        font-size: 14px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 4px;
    }
    .dark .empty-title { color: #6b7280; }
    .empty-sub { font-size: 12.5px; color: #9ca3af; }

    /* ========================================
       PAGINATION
    ======================================== */
    .pagination-wrap {
        padding: 14px 16px;
        border-top: 1px solid #f3f4f6;
        background: #fafafa;
        border-radius: 0 0 var(--radius) var(--radius);
    }
    .dark .pagination-wrap {
        background: #1a1f2e;
        border-top-color: rgba(255,255,255,.06);
    }

    /* ========================================
       MODAL
    ======================================== */
    .modal-backdrop {
        position: fixed; inset: 0;
        background: rgba(0,0,0,.5);
        backdrop-filter: blur(4px);
        z-index: 50;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        animation: fadeIn .2s ease;
    }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    .modal-panel {
        background: #fff;
        border-radius: var(--radius);
        width: 100%;
        max-width: 480px;
        box-shadow: 0 24px 64px rgba(0,0,0,.18);
        overflow: hidden;
        animation: slideUp .25s cubic-bezier(.16,1,.3,1);
        border: 1px solid rgba(0,0,0,.07);
        position: relative;
    }
    .dark .modal-panel {
        background: #141720;
        border-color: rgba(255,255,255,.08);
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px) scale(.97); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 22px 16px;
        border-bottom: 1px solid #f3f4f6;
    }
    .dark .modal-header { border-bottom-color: rgba(255,255,255,.07); }

    .modal-icon {
        width: 40px; height: 40px;
        border-radius: 10px;
        background: rgba(79,70,229,.1);
        color: #4338ca;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .modal-title {
        font-size: 15px;
        font-weight: 800;
        color: #111827;
    }
    .dark .modal-title { color: #f3f4f6; }
    .modal-sub {
        font-size: 12px;
        color: #6b7280;
        margin-top: 2px;
    }

    .modal-close {
        width: 32px; height: 32px;
        display: flex; align-items: center; justify-content: center;
        border-radius: 8px;
        border: 1.5px solid #e5e7eb;
        background: #fff;
        color: #9ca3af;
        cursor: pointer;
        font-size: 16px;
        transition: all var(--trans);
    }
    .dark .modal-close {
        background: transparent;
        border-color: rgba(255,255,255,.1);
    }
    .modal-close:hover { border-color: var(--red); color: var(--red); }

    .modal-body { padding: 22px; }

    /* File input */
    .file-label {
        font-size: 12px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 8px;
        display: block;
        letter-spacing: .2px;
    }
    .dark .file-label { color: #9ca3af; }

    .file-drop {
        border: 2px dashed #e5e7eb;
        border-radius: var(--radius-sm);
        padding: 28px 16px;
        text-align: center;
        background: #f9fafb;
        cursor: pointer;
        transition: all var(--trans);
        position: relative;
    }
    .dark .file-drop { background: #1c2130; border-color: rgba(255,255,255,.1); }
    .file-drop:hover { border-color: #4f46e5; background: rgba(79,70,229,.04); }
    .file-drop input[type="file"] {
        position: absolute; inset: 0;
        opacity: 0; cursor: pointer; width: 100%; height: 100%;
    }
    .file-drop i { font-size: 32px; color: #9ca3af; margin-bottom: 8px; display: block; }
    .file-drop-title { font-size: 13px; font-weight: 700; color: #374151; }
    .dark .file-drop-title { color: #9ca3af; }
    .file-drop-hint { font-size: 11px; color: #9ca3af; margin-top: 3px; }

    .modal-footer {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        padding: 16px 22px;
        border-top: 1px solid #f3f4f6;
        background: #fafafa;
    }
    .dark .modal-footer { border-top-color: rgba(255,255,255,.07); background: #1c2130; }

    /* Loading overlay inside modal */
    .modal-loading {
        position: absolute; inset: 0;
        background: rgba(255,255,255,.9);
        backdrop-filter: blur(4px);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        z-index: 10;
        border-radius: var(--radius);
    }
    .dark .modal-loading { background: rgba(20,23,32,.92); }
    .modal-loading i { font-size: 36px; color: #4f46e5; animation: spin .7s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }
    .modal-loading span { font-size: 13px; font-weight: 700; color: #374151; }
    .dark .modal-loading span { color: #9ca3af; }

    /* Delete confirm modal specific */
    .modal-icon.danger {
        background: rgba(192,21,42,.1);
        color: var(--red);
    }

    /* ========================================
       RESPONSIVE
    ======================================== */
    @media (max-width: 768px) {
        th:nth-child(3), td:nth-child(3),
        th:nth-child(4), td:nth-child(4) { display: none; }
    }
    @media (max-width: 520px) {
        .page-header { flex-direction: column; }
        .page-actions { width: 100%; }
        .btn { flex: 1; justify-content: center; }
    }
</style>

{{-- Alpine state for modals --}}
<div x-data="{
    importOpen: false,
    importLoading: false,
    deleteOpen: false,
    deleteUrl: '',
    deleteName: '',
    openDelete(url, name) {
        this.deleteUrl = url;
        this.deleteName = name;
        this.deleteOpen = true;
    }
}">

    {{-- ========================
         PAGE HEADER
    ========================= --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-eyebrow">
                <i class="ph-fill ph-buildings"></i>
                Administración
            </div>
            <h2 class="page-title">
                <i class="ph-fill ph-buildings"></i>
                Gestión de Áreas
            </h2>
            <p class="page-subtitle">Administración de oficinas y gerencias institucionales</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('admin.areas.export') }}" class="btn btn-ghost">
                <i class="ph-bold ph-download-simple"></i>
                <span>Exportar</span>
            </a>
            <button type="button" class="btn btn-indigo" @click="importOpen = true">
                <i class="ph-bold ph-upload-simple"></i>
                <span>Importar</span>
            </button>
            <a href="{{ route('admin.areas.create') }}" class="btn btn-primary">
                <i class="ph-bold ph-plus"></i>
                <span>Nueva Área</span>
            </a>
        </div>
    </div>

    {{-- ========================
         STATS
    ========================= --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon red"><i class="ph-fill ph-buildings"></i></div>
            <div>
                <div class="stat-val">{{ $areas->total() }}</div>
                <div class="stat-label">Total áreas</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon indigo"><i class="ph-fill ph-building"></i></div>
            <div>
                <div class="stat-val">{{ $areas->where('es_interna', true)->count() }}</div>
                <div class="stat-label">Internas</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon orange"><i class="ph-fill ph-globe-hemisphere-west"></i></div>
            <div>
                <div class="stat-val">{{ $areas->where('es_interna', false)->count() }}</div>
                <div class="stat-label">Externas</div>
            </div>
        </div>
    </div>

    {{-- ========================
         TOOLBAR
    ========================= --}}
    <div class="toolbar-card">
        <form action="{{ route('admin.areas.index') }}" method="GET"
              style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
            <div class="search-wrap">
                <i class="ph ph-magnifying-glass"></i>
                <input type="text" name="search" class="search-input"
                       value="{{ request('search') }}"
                       placeholder="Buscar por denominación de área…">
            </div>
            <button type="submit" class="btn-search">Buscar</button>
            @if(request('search'))
                <a href="{{ route('admin.areas.index') }}" class="btn-clear" title="Limpiar">
                    <i class="ph-bold ph-x"></i>
                </a>
            @endif
        </form>
    </div>

    {{-- ========================
         TABLE
    ========================= --}}
    <div class="table-card">
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>Dependencia</th>
                        <th>Tipo</th>
                        <th>Contacto</th>
                        <th>Documentación</th>
                        <th style="text-align:center; width:80px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($areas as $area)
                    <tr>
                        {{-- Name --}}
                        <td>
                            <span class="area-name">{{ $area->nombre }}</span>
                        </td>

                        {{-- Type badge --}}
                        <td>
                            @if($area->es_interna)
                                <span class="badge badge-interna">
                                    <i class="ph-fill ph-building"></i> Interna
                                </span>
                            @else
                                <span class="badge badge-externa">
                                    <i class="ph-fill ph-globe-hemisphere-west"></i> Externa
                                </span>
                            @endif
                        </td>

                        {{-- Contact --}}
                        <td>
                            @if($area->telefono)
                                <div class="contact-line">
                                    <i class="ph-fill ph-phone"></i>
                                    {{ $area->telefono }}
                                </div>
                            @endif
                            @if($area->anexo_jefe)
                                <div class="contact-line">
                                    <i class="ph-fill ph-phone-call"></i>
                                    Jefe: {{ $area->anexo_jefe }}
                                </div>
                            @endif
                            @if($area->anexo_secretaria)
                                <div class="contact-line">
                                    <i class="ph-fill ph-phone-call"></i>
                                    Sec.: {{ $area->anexo_secretaria }}
                                </div>
                            @endif
                            @if(empty($area->telefono) && empty($area->anexo_jefe) && empty($area->anexo_secretaria))
                                <span style="font-size:11.5px; color:#d1d5db; font-style:italic;">Sin contacto</span>
                            @endif
                        </td>

                        {{-- Docs --}}
                        <td>
                            <span class="doc-pill">
                                <i class="ph-fill ph-file-pdf" style="color:#ef4444;"></i>
                                Acta
                            </span>
                            @if($area->es_interna)
                                <span class="doc-pill">
                                    <i class="ph-fill ph-file-text" style="color:#f59e0b;"></i>
                                    Guía Desplaz.
                                </span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div style="display:flex; align-items:center; justify-content:center; gap:6px;">
                                <a href="{{ route('admin.areas.edit', $area) }}"
                                   class="action-btn edit" title="Editar área">
                                    <i class="ph-bold ph-pencil-simple"></i>
                                </a>
                                <button type="button"
                                        class="action-btn delete"
                                        title="Eliminar área"
                                        @click="openDelete('{{ route('admin.areas.destroy', $area) }}', '{{ addslashes($area->nombre) }}')">
                                    <i class="ph-bold ph-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="ph-bold ph-buildings"></i>
                                </div>
                                <p class="empty-title">
                                    @if(request('search'))
                                        Sin resultados para "{{ request('search') }}"
                                    @else
                                        No hay áreas registradas aún
                                    @endif
                                </p>
                                <p class="empty-sub">
                                    @if(request('search'))
                                        Intenta con otra búsqueda o limpia el filtro
                                    @else
                                        Crea tu primera área con el botón <strong>Nueva Área</strong>
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($areas->hasPages())
        <div class="pagination-wrap">
            {{ $areas->links('vendor.pagination.tailwind') }}
        </div>
        @endif
    </div>


    {{-- ========================
         IMPORT MODAL
    ========================= --}}
    <div class="modal-backdrop" x-show="importOpen" x-cloak @click.self="importOpen = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <div class="modal-panel" @click.stop>

            {{-- Loading overlay --}}
            <div class="modal-loading" x-show="importLoading" x-cloak>
                <i class="ph-bold ph-circle-notch"></i>
                <span>Procesando archivo…</span>
            </div>

            <div class="modal-header">
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="modal-icon"><i class="ph-fill ph-file-csv"></i></div>
                    <div>
                        <p class="modal-title">Importar Áreas</p>
                        <p class="modal-sub">Sube un archivo Excel o CSV</p>
                    </div>
                </div>
                <button class="modal-close" @click="importOpen = false">
                    <i class="ph-bold ph-x"></i>
                </button>
            </div>

            <div class="modal-body">
                <form action="{{ route('admin.areas.import') }}" method="POST"
                      enctype="multipart/form-data"
                      id="importForm"
                      @submit.prevent="importLoading = true; $el.submit()">
                    @csrf

                    <label class="file-label">Seleccionar archivo</label>
                    <div class="file-drop">
                        <input type="file" name="file" accept=".xlsx,.csv,.txt,.xls" required id="fileInput">
                        <i class="ph-bold ph-cloud-arrow-up" id="fileIcon"></i>
                        <p class="file-drop-title" id="fileTitle">Arrastra tu archivo aquí</p>
                        <p class="file-drop-hint" id="fileHint">o haz click para seleccionarlo — .xlsx, .csv, .xls</p>
                    </div>

                    @error('file')
                        <p style="margin-top:8px; font-size:12px; color:var(--red); font-weight:600; background:var(--red-dim); padding:8px 10px; border-radius:8px;">
                            <i class="ph-fill ph-warning-circle" style="margin-right:4px;"></i>{{ $message }}
                        </p>
                    @enderror
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" @click="importOpen = false">Cancelar</button>
                <button type="submit" form="importForm" class="btn btn-indigo"
                        @click="importLoading = true">
                    <i class="ph-bold ph-upload-simple"></i>
                    Importar
                </button>
            </div>
        </div>
    </div>


    {{-- ========================
         DELETE CONFIRM MODAL
    ========================= --}}
    <div class="modal-backdrop" x-show="deleteOpen" x-cloak @click.self="deleteOpen = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">

        <div class="modal-panel" style="max-width:400px;" @click.stop>
            <div class="modal-header">
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="modal-icon danger"><i class="ph-fill ph-trash"></i></div>
                    <div>
                        <p class="modal-title">Eliminar Área</p>
                        <p class="modal-sub">Esta acción no se puede deshacer</p>
                    </div>
                </div>
                <button class="modal-close" @click="deleteOpen = false">
                    <i class="ph-bold ph-x"></i>
                </button>
            </div>

            <div class="modal-body">
                <p style="font-size:13.5px; color:#374151; line-height:1.6;">
                    ¿Confirmas la eliminación de
                    <strong x-text="deleteName" style="color:#111827;"></strong>?
                </p>
                <p style="font-size:12px; color:#9ca3af; margin-top:8px; display:flex; align-items:center; gap:6px;">
                    <i class="ph-fill ph-warning" style="color:#f59e0b;"></i>
                    No funcionará si existen equipos asignados a esta área.
                </p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" @click="deleteOpen = false">Cancelar</button>
                <form :action="deleteUrl" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-primary">
                        <i class="ph-bold ph-trash"></i>
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>{{-- /x-data --}}

<script>
    // File input: show filename when selected
    const fileInput = document.getElementById('fileInput');
    if (fileInput) {
        fileInput.addEventListener('change', () => {
            const name = fileInput.files[0]?.name ?? '';
            if (name) {
                document.getElementById('fileIcon').className = 'ph-fill ph-file-text';
                document.getElementById('fileIcon').style.color = '#4f46e5';
                document.getElementById('fileTitle').textContent = name;
                document.getElementById('fileHint').textContent = 'Archivo listo para importar';
            }
        });
    }
</script>

@endsection