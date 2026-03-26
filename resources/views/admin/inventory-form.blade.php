@extends('layouts.app')

@section('title', isset($radio) ? 'Editar Radio' : 'Registrar Radio')
@section('page_title', isset($radio) ? 'Editar Radio' : 'Registrar Radio')

@section('content')
<div style="max-width:820px; margin:0 auto;">

    {{-- Page Header --}}
    <div class="page-header" style="margin-bottom:20px;">
        <div class="page-header-left">
            <div class="page-eyebrow">
                <i class="ph-fill ph-walkie-talkie"></i> Gestión de Inventario
            </div>
            <h2 class="page-title">
                <i class="ph-fill {{ isset($radio) ? 'ph-pencil-simple' : 'ph-plus-circle' }}"></i>
                {{ isset($radio) ? 'Editar Radio' : 'Registrar Radio' }}
            </h2>
            <p class="page-subtitle">
                {{ isset($radio) ? 'Modifica los datos de la radio #' . $radio->nro_serie : 'Alta de equipo individual al inventario de OTI' }}
            </p>
        </div>
        <a href="{{ route('admin.inventory') }}" class="btn btn-ghost">
            <i class="ph ph-arrow-left"></i> Volver al Inventario
        </a>
    </div>

    <form action="{{ isset($radio) ? route('admin.inventory.update', $radio->id) : route('admin.inventory.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($radio)) @method('PUT') @endif

        {{-- ===== SECCIÓN 1: Datos Técnicos ===== --}}
        <div class="section-card" style="margin-bottom:14px;">
            <div class="section-header">
                <div class="section-icon red"><i class="ph-fill ph-walkie-talkie"></i></div>
                <div>
                    <p class="section-title">Datos Técnicos del Equipo</p>
                    <p class="section-sub">Identificación y características del handy</p>
                </div>
            </div>
            <div class="section-body">
                {{-- Row 1: Serie / Cód / Estado --}}
                <div class="field-grid cols-3" style="margin-bottom:14px;">
                    <div class="field-group">
                        <label class="field-label" for="nro_serie">
                            N° de Serie <span class="required">*</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-barcode input-icon"></i>
                            <input type="text" id="nro_serie" name="nro_serie"
                                   value="{{ old('nro_serie', $radio->nro_serie ?? '') }}"
                                   class="form-input {{ $errors->has('nro_serie') ? 'has-error' : '' }}"
                                   placeholder="Ej. 446NJE8021" required>
                        </div>
                        @error('nro_serie')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="cod_patrimonial">
                            Cód. Patrimonial <span class="optional">Opcional</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-hash input-icon"></i>
                            <input type="text" id="cod_patrimonial" name="cod_patrimonial"
                                   value="{{ old('cod_patrimonial', $radio->cod_patrimonial ?? '') }}"
                                   class="form-input"
                                   placeholder="Ej. 1020034">
                        </div>
                        @error('cod_patrimonial')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="estado_operativo">
                            Estado Operativo <span class="required">*</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-cell-signal-full input-icon"></i>
                            <select id="estado_operativo" name="estado_operativo" required
                                    class="form-select {{ $errors->has('estado_operativo') ? 'has-error' : '' }}">
                                @foreach(['Operativo','Regular','Mantenimiento','Malo'] as $op)
                                    <option value="{{ $op }}"
                                        {{ old('estado_operativo', $radio->estado_operativo ?? 'Operativo') === $op ? 'selected' : '' }}>
                                        {{ $op === 'Mantenimiento' ? 'En Mantenimiento' : $op }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('estado_operativo')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Row 2: Marca / Modelo / Proyecto --}}
                <div class="field-grid cols-3">
                    <div class="field-group">
                        <label class="field-label" for="marca">
                            Marca <span class="required">*</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-tag input-icon"></i>
                            <input type="text" id="marca" name="marca"
                                   value="{{ old('marca', $radio->marca ?? 'Motorola') }}"
                                   class="form-input {{ $errors->has('marca') ? 'has-error' : '' }}"
                                   placeholder="Ej. Motorola" required>
                        </div>
                        @error('marca')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="modelo">
                            Modelo <span class="required">*</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-identification-badge input-icon"></i>
                            <input type="text" id="modelo" name="modelo"
                                   value="{{ old('modelo', $radio->modelo ?? 'DEP450') }}"
                                   class="form-input {{ $errors->has('modelo') ? 'has-error' : '' }}"
                                   placeholder="Ej. DEP450" required>
                        </div>
                        @error('modelo')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="proyecto_origen">
                            Proyecto de Origen <span class="optional">Opcional</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-briefcase input-icon"></i>
                            <input type="text" id="proyecto_origen" name="proyecto_origen"
                                   value="{{ old('proyecto_origen', $radio->proyecto_origen ?? '') }}"
                                   class="form-input"
                                   placeholder="Ej. Proyecto Banda Ancha 2023">
                        </div>
                        @error('proyecto_origen')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== SECCIÓN 2: Asignación ===== --}}
        @if(!isset($radio))
        <div class="section-card" style="margin-bottom:14px;">
            <div class="section-header">
                <div class="section-icon indigo"><i class="ph-fill ph-map-pin"></i></div>
                <div>
                    <p class="section-title">Asignación Inicial</p>
                    <p class="section-sub">Ubicación y responsable al momento del alta</p>
                </div>
            </div>
            <div class="section-body">
                {{-- Info banner --}}
                <div style="display:flex; align-items:flex-start; gap:10px; padding:12px 14px; background:rgba(79,70,229,.07); border:1px solid rgba(79,70,229,.2); border-radius:10px; margin-bottom:16px;">
                    <i class="ph-fill ph-info" style="color:#4f46e5; font-size:18px; flex-shrink:0; margin-top:1px;"></i>
                    <p style="font-size:12.5px; color:#3730a3; line-height:1.6; font-weight:500;">
                        Todo equipo se da de alta bajo custodia de <strong>OTI</strong>.
                        Para transferir a otra área, usa la opción <strong>Historial</strong> desde el inventario.
                    </p>
                </div>

                <div class="field-grid">
                    <div class="field-group">
                        <label class="field-label">Área Inicial (Custodia OTI)</label>
                        @if(isset($otiArea))
                            <input type="hidden" name="area_actual_id" value="{{ $otiArea->id }}">
                            <div style="display:flex; align-items:center; gap:8px; padding:10px 14px; background:rgba(79,70,229,.07); border:1.5px solid rgba(79,70,229,.25); border-radius:8px; font-size:13.5px; font-weight:700; color:#4338ca;">
                                <i class="ph-fill ph-building" style="font-size:16px;"></i>
                                {{ $otiArea->nombre }} <span style="font-size:11px; color:#818cf8; font-weight:500; margin-left:4px;">(OTI)</span>
                            </div>
                        @else
                            <div class="input-wrap">
                                <i class="ph ph-buildings input-icon"></i>
                                <select name="area_actual_id" required class="form-select">
                                    @foreach($areas as $area)
                                        <option value="{{ $area->id }}" {{ old('area_actual_id') == $area->id ? 'selected' : '' }}>
                                            {{ $area->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="responsable_actual_id">
                            Responsable
                            <span class="optional">Opcional</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-user input-icon"></i>
                            <select id="responsable_actual_id" name="responsable_actual_id" class="form-select">
                                <option value="">Sin asignar inmediatamente</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('responsable_actual_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->nombres }} {{ $user->apellidos }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('responsable_actual_id')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- ===== SECCIÓN 3: Accesorios ===== --}}
        <div class="section-card" style="margin-bottom:14px;">
            <div class="section-header">
                <div class="section-icon green"><i class="ph-fill ph-package"></i></div>
                <div>
                    <p class="section-title">Accesorios Incluidos</p>
                    <p class="section-sub">Marca los accesorios presentes físicamente al ingreso</p>
                </div>
            </div>
            <div class="section-body">
                <div style="display:grid; grid-template-columns:repeat(5,1fr); gap:10px;">
                    @php
                        $accs = [
                            ['field' => 'inc_bateria',      'label' => 'Batería',     'icon' => 'ph-battery-full'],
                            ['field' => 'inc_antena',       'label' => 'Antena',       'icon' => 'ph-broadcast'],
                            ['field' => 'inc_cargador',     'label' => 'Cargador',     'icon' => 'ph-plugs'],
                            ['field' => 'inc_power_supply', 'label' => 'Power Supply', 'icon' => 'ph-lightning'],
                            ['field' => 'inc_belt_clip',    'label' => 'Belt Clip',    'icon' => 'ph-paperclip'],
                        ];
                    @endphp
                    @foreach($accs as $acc)
                    <label for="{{ $acc['field'] }}" style="display:flex; flex-direction:column; align-items:center; gap:6px; padding:14px 8px; border:2px solid #e5e7eb; border-radius:10px; cursor:pointer; text-align:center; user-select:none; transition:all .2s;"
                           onmouseenter="this.style.borderColor='#059669'; this.style.background='rgba(5,150,105,.04)'"
                           onmouseleave="if(!this.querySelector('input').checked){this.style.borderColor='#e5e7eb'; this.style.background=''}">
                        <input type="checkbox" id="{{ $acc['field'] }}" name="{{ $acc['field'] }}" value="1"
                               {{ old($acc['field'], isset($radio) ? $radio->{$acc['field']} : 1) ? 'checked' : '' }}
                               class="acc-checkbox"
                               onchange="updateAcc(this)"
                               style="display:none;">
                        <i class="ph-fill {{ $acc['icon'] }}" style="font-size:24px; color:#9ca3af; transition:color .2s;"></i>
                        <span style="font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; color:#6b7280;">{{ $acc['label'] }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- ===== SECCIÓN 4: Documentación (solo crear) ===== --}}
        @if(!isset($radio))
        <div class="section-card" style="margin-bottom:14px;">
            <div class="section-header">
                <div class="section-icon dark-icon"><i class="ph-fill ph-file-pdf"></i></div>
                <div>
                    <p class="section-title">Documentación de Origen <span style="font-size:10px; color:#9ca3af; font-weight:500; margin-left:6px;">Opcional</span></p>
                    <p class="section-sub">Guía de desplazamiento escaneada si el equipo viene con documento previo</p>
                </div>
            </div>
            <div class="section-body">
                <div style="display:flex; align-items:flex-start; gap:10px; padding:12px 14px; background:rgba(59,130,246,.07); border:1px solid rgba(59,130,246,.2); border-radius:10px; margin-bottom:16px;">
                    <i class="ph-fill ph-info" style="color:#3b82f6; font-size:18px; flex-shrink:0; margin-top:1px;"></i>
                    <p style="font-size:12.5px; color:#1e40af; line-height:1.6;">
                        Si adjuntas un PDF, el sistema lo catalogará como la <strong>Guía de Desplazamiento Inicial</strong>
                        y abrirá un movimiento de préstamo directo al área y responsable configurados.
                    </p>
                </div>
                <div class="field-group">
                    <label class="field-label" for="guia_pdf">
                        Guía de Desplazamiento (PDF)
                        <span class="optional">Solo PDF</span>
                    </label>
                    <input type="file" id="guia_pdf" name="guia_pdf" accept=".pdf"
                           style="display:block; width:100%; font-size:13px; color:#6b7280; border:1.5px solid #e5e7eb; border-radius:8px; padding:8px 12px; background:#f9fafb; cursor:pointer;"
                           class="{{ $errors->has('guia_pdf') ? 'has-error' : '' }}">
                    @error('guia_pdf')
                        <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        @endif

        {{-- Footer --}}
        <div style="display:flex; justify-content:flex-end; gap:10px; padding:4px 0 20px;">
            <a href="{{ route('admin.inventory') }}" class="btn btn-ghost">Cancelar</a>
            <button type="submit" class="btn btn-primary">
                <i class="ph-bold ph-check"></i>
                {{ isset($radio) ? 'Guardar Cambios' : 'Confirmar y Guardar' }}
            </button>
        </div>
    </form>
</div>

<script>
    // Sync checkbox visual state on load and on change
    function updateAcc(checkbox) {
        const label = checkbox.closest('label');
        const icon  = label.querySelector('i');
        if (checkbox.checked) {
            label.style.borderColor = '#059669';
            label.style.background  = 'rgba(5,150,105,.06)';
            icon.style.color = '#059669';
        } else {
            label.style.borderColor = '#e5e7eb';
            label.style.background  = '';
            icon.style.color = '#9ca3af';
        }
    }
    // Apply visual state on page load
    document.querySelectorAll('.acc-checkbox').forEach(cb => updateAcc(cb));
</script>

@endsection
