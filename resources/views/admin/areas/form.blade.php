@extends('layouts.app')

@section('title', isset($area) ? 'Editar Área' : 'Nueva Área')
@section('page_title', isset($area) ? 'Editar Área' : 'Nueva Área')

@section('content')
<div style="max-width:760px; margin:0 auto;">

    {{-- Header --}}
    <div class="page-header" style="margin-bottom:20px;">
        <div class="page-header-left">
            <div class="page-eyebrow"><i class="ph-fill ph-buildings"></i> Gestión de Áreas</div>
            <h2 class="page-title">
                <i class="ph-fill {{ isset($area) ? 'ph-pencil-simple' : 'ph-plus-circle' }}"></i>
                {{ isset($area) ? 'Editar Área' : 'Nueva Área' }}
            </h2>
            <p class="page-subtitle">{{ isset($area) ? 'Modifica los datos de la dependencia' : 'Registra una nueva oficina o institución' }}</p>
        </div>
        <a href="{{ route('admin.areas.index') }}" class="btn btn-ghost">
            <i class="ph ph-arrow-left"></i> Volver
        </a>
    </div>

    <form action="{{ isset($area) ? route('admin.areas.update', $area) : route('admin.areas.store') }}" method="POST">
        @csrf
        @if(isset($area)) @method('PUT') @endif

        {{-- Nombre --}}
        <div class="section-card" style="margin-bottom:16px;">
            <div class="section-header">
                <div class="section-icon red"><i class="ph-fill ph-buildings"></i></div>
                <div>
                    <p class="section-title">Identificación del Área</p>
                    <p class="section-sub">Nombre oficial de la dependencia o institución</p>
                </div>
            </div>
            <div class="section-body">
                <div class="field-group">
                    <label class="field-label" for="nombre">
                        Nombre Completo
                        <span class="required">*</span>
                    </label>
                    <div class="input-wrap">
                        <i class="ph ph-buildings input-icon"></i>
                        <input type="text" id="nombre" name="nombre"
                               value="{{ old('nombre', $area->nombre ?? '') }}"
                               class="form-input {{ $errors->has('nombre') ? 'has-error' : '' }}"
                               placeholder="Ej. Gerencia Regional de Desarrollo Social"
                               required>
                    </div>
                    @error('nombre')
                        <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Tipo de área --}}
        <div class="section-card" style="margin-bottom:16px;">
            <div class="section-header">
                <div class="section-icon indigo"><i class="ph-fill ph-file-text"></i></div>
                <div>
                    <p class="section-title">Contexto Lógico del Destino</p>
                    <p class="section-sub">Condiciona qué documentos PDF se generan en los préstamos</p>
                </div>
            </div>
            <div class="section-body">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    
                    {{-- Interna --}}
                    <input type="radio" name="es_interna" id="es_interna_1" value="1"
                           class="radio-card-input" {{ old('es_interna', $area->es_interna ?? 1) == 1 ? 'checked' : '' }}>
                    <label for="es_interna_1" class="radio-card">
                        <div class="radio-dot" style="border-color:{{ old('es_interna', $area->es_interna ?? 1) == 1 ? '#4f46e5' : '#d1d5db' }};">
                            <div class="radio-dot-inner"></div>
                        </div>
                        <div style="flex:1; min-width:0;">
                            <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                                <i class="ph-fill ph-building" style="font-size:20px; color:#4f46e5;"></i>
                                <span style="font-weight:700; color:#111827; font-size:13.5px;">Área Interna (GORE)</span>
                            </div>
                            <p style="font-size:11.5px; color:#6b7280; line-height:1.5;">Dependencias dentro de las instalaciones del Gobierno Regional.</p>
                            <span class="badge badge-indigo" style="margin-top:8px;">Genera Acta + Guía</span>
                        </div>
                    </label>

                    {{-- Externa --}}
                    <input type="radio" name="es_interna" id="es_interna_0" value="0"
                           class="radio-card-input" {{ old('es_interna', $area->es_interna ?? 1) == 0 ? 'checked' : '' }}>
                    <label for="es_interna_0" class="radio-card">
                        <div class="radio-dot" style="border-color:{{ old('es_interna', $area->es_interna ?? 1) == 0 ? '#ea580c' : '#d1d5db' }};">
                            <div class="radio-dot-inner" style="background:#ea580c;"></div>
                        </div>
                        <div style="flex:1; min-width:0;">
                            <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                                <i class="ph-fill ph-globe-hemisphere-west" style="font-size:20px; color:#ea580c;"></i>
                                <span style="font-weight:700; color:#111827; font-size:13.5px;">Institución Externa</span>
                            </div>
                            <p style="font-size:11.5px; color:#6b7280; line-height:1.5;">Municipios, PNP, Redes de Salud y otros externos.</p>
                            <span class="badge badge-orange" style="margin-top:8px;">Solo Acta</span>
                        </div>
                    </label>
                </div>
                @error('es_interna')
                    <p class="field-error" style="margin-top:8px;"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Contacto --}}
        <div class="section-card" style="margin-bottom:16px;">
            <div class="section-header">
                <div class="section-icon gray"><i class="ph-fill ph-address-book"></i></div>
                <div>
                    <p class="section-title">Información de Contacto</p>
                    <p class="section-sub">Teléfono y anexos — opcional</p>
                </div>
            </div>
            <div class="section-body">
                <div class="field-grid cols-3">
                    <div class="field-group">
                        <label class="field-label" for="telefono">
                            Teléfono Principal
                            <span class="optional">Opcional</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-phone input-icon"></i>
                            <input type="text" id="telefono" name="telefono"
                                   value="{{ old('telefono', $area->telefono ?? '') }}"
                                   class="form-input {{ $errors->has('telefono') ? 'has-error' : '' }}"
                                   placeholder="Ej. 052-123456">
                        </div>
                        @error('telefono')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="anexo_jefe">
                            Anexo del Jefe
                            <span class="optional">Opcional</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-phone-call input-icon"></i>
                            <input type="text" id="anexo_jefe" name="anexo_jefe"
                                   value="{{ old('anexo_jefe', $area->anexo_jefe ?? '') }}"
                                   class="form-input {{ $errors->has('anexo_jefe') ? 'has-error' : '' }}"
                                   placeholder="Ej. 105">
                        </div>
                        @error('anexo_jefe')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="anexo_secretaria">
                            Anexo de Secretaria
                            <span class="optional">Opcional</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-phone-call input-icon"></i>
                            <input type="text" id="anexo_secretaria" name="anexo_secretaria"
                                   value="{{ old('anexo_secretaria', $area->anexo_secretaria ?? '') }}"
                                   class="form-input {{ $errors->has('anexo_secretaria') ? 'has-error' : '' }}"
                                   placeholder="Ej. 106">
                        </div>
                        @error('anexo_secretaria')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="section-footer">
                <p class="footer-hint">
                    <i class="ph-fill ph-info"></i>
                    Para áreas internas, el teléfono principal se sincroniza en todas ellas
                </p>
                <button type="submit" class="btn btn-primary">
                    <i class="ph-bold ph-floppy-disk"></i>
                    {{ isset($area) ? 'Guardar Cambios' : 'Registrar Área' }}
                </button>
            </div>
        </div>
    </form>

</div>

<style>
    /* Fix radio dot on checked via JS since peer is Tailwind-dependent */
    .radio-card-input:checked + .radio-card .radio-dot { border-color: #4f46e5; }
    #es_interna_0:checked + .radio-card .radio-dot { border-color: #ea580c; }
    .radio-card-input:checked + .radio-card .radio-dot-inner { opacity: 1; }
</style>

@endsection
