@extends('layouts.app')

@section('title', isset($user) ? 'Editar Usuario' : 'Nuevo Usuario')
@section('page_title', isset($user) ? 'Editar Usuario' : 'Nuevo Usuario')

@section('content')
<div style="max-width:680px; margin:0 auto;">

    {{-- Page Header --}}
    <div class="page-header" style="margin-bottom:20px;">
        <div class="page-header-left">
            <div class="page-eyebrow"><i class="ph-fill ph-users-three"></i> Gestión de Usuarios</div>
            <h2 class="page-title">
                <i class="ph-fill {{ isset($user) ? 'ph-pencil-simple' : 'ph-user-plus' }}"></i>
                {{ isset($user) ? 'Editar Usuario' : 'Nuevo Usuario' }}
            </h2>
            <p class="page-subtitle">
                {{ isset($user) ? 'Modificar datos de acceso y permisos' : 'Registrar administrador, operador o usuario base' }}
            </p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-ghost">
            <i class="ph ph-arrow-left"></i> Volver
        </a>
    </div>

    <form action="{{ isset($user) ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST">
        @csrf
        @if(isset($user)) @method('PUT') @endif

        {{-- Sección 1: Identidad --}}
        <div class="section-card" style="margin-bottom:16px;">
            <div class="section-header">
                <div class="section-icon red"><i class="ph-fill ph-identification-card"></i></div>
                <div>
                    <p class="section-title">Identidad y Acceso</p>
                    <p class="section-sub">DNI, rol y credenciales del sistema</p>
                </div>
            </div>
            <div class="section-body">
                <div class="field-grid" style="margin-bottom:14px;">
                    {{-- DNI --}}
                    <div class="field-group">
                        <label class="field-label" for="dni">
                            DNI <span class="required">*</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-identification-card input-icon"></i>
                            <input type="text" id="dni" name="dni"
                                   value="{{ old('dni', $user->dni ?? '') }}"
                                   maxlength="8"
                                   class="form-input {{ $errors->has('dni') ? 'has-error' : '' }}"
                                   placeholder="8 dígitos"
                                   required>
                        </div>
                        @error('dni')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Rol --}}
                    <div class="field-group">
                        <label class="field-label" for="rol">
                            Nivel de Rol <span class="required">*</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-shield-star input-icon"></i>
                            <select id="rol" name="rol" required
                                    class="form-select {{ $errors->has('rol') ? 'has-error' : '' }}">
                                <option value="" disabled {{ !isset($user) ? 'selected' : '' }}>Selecciona…</option>
                                <option value="admin"    {{ old('rol', $user->rol ?? '') === 'admin'    ? 'selected' : '' }}>Administrador Total</option>
                                <option value="operador" {{ old('rol', $user->rol ?? '') === 'operador' ? 'selected' : '' }}>Operador OTI</option>
                                <option value="usuario"  {{ old('rol', $user->rol ?? '') === 'usuario'  ? 'selected' : '' }}>Usuario General</option>
                            </select>
                        </div>
                        @error('rol')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Contraseña --}}
                <div class="field-group" x-data="{ show: false }">
                    <label class="field-label" for="password">
                        Contraseña
                        @if(isset($user))
                            <span class="optional">Dejar en blanco para no cambiar</span>
                        @else
                            <span class="required">*</span>
                        @endif
                    </label>
                    <div class="input-wrap">
                        <i class="ph ph-lock-key input-icon"></i>
                        <input :type="show ? 'text' : 'password'"
                               id="password" name="password"
                               {{ isset($user) ? '' : 'required' }}
                               placeholder="Mín. 6 caracteres"
                               class="form-input {{ $errors->has('password') ? 'has-error' : '' }}"
                               style="padding-right:40px;">
                        <button type="button" class="pw-toggle" @click="show = !show">
                            <i :class="show ? 'ph-fill ph-eye-slash' : 'ph-fill ph-eye'"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Sección 2: Datos Personales --}}
        <div class="section-card" style="margin-bottom:16px;">
            <div class="section-header">
                <div class="section-icon gray"><i class="ph-fill ph-user"></i></div>
                <div>
                    <p class="section-title">Datos Personales</p>
                    <p class="section-sub">Nombres, apellidos y contacto</p>
                </div>
            </div>
            <div class="section-body">
                <div class="field-grid" style="margin-bottom:14px;">
                    <div class="field-group">
                        <label class="field-label" for="nombres">
                            Nombres <span class="required">*</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-user input-icon"></i>
                            <input type="text" id="nombres" name="nombres"
                                   value="{{ old('nombres', $user->nombres ?? '') }}"
                                   class="form-input {{ $errors->has('nombres') ? 'has-error' : '' }}"
                                   placeholder="Ej. Carlos Andrés" required>
                        </div>
                        @error('nombres')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="apellidos">
                            Apellidos <span class="required">*</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-user-list input-icon"></i>
                            <input type="text" id="apellidos" name="apellidos"
                                   value="{{ old('apellidos', $user->apellidos ?? '') }}"
                                   class="form-input {{ $errors->has('apellidos') ? 'has-error' : '' }}"
                                   placeholder="Ej. Quispe Mamani" required>
                        </div>
                        @error('apellidos')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="field-grid">
                    <div class="field-group">
                        <label class="field-label" for="celular">
                            Celular <span class="optional">Opcional</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-device-mobile input-icon"></i>
                            <input type="tel" id="celular" name="celular"
                                   value="{{ old('celular', $user->celular ?? '') }}"
                                   class="form-input"
                                   placeholder="9xx xxx xxx">
                        </div>
                    </div>
                    <div class="field-group">
                        <label class="field-label" for="cargo">
                            Cargo <span class="optional">Opcional</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph ph-briefcase input-icon"></i>
                            <input type="text" id="cargo" name="cargo"
                                   value="{{ old('cargo', $user->cargo ?? '') }}"
                                   class="form-input"
                                   placeholder="Ej. Director de Finanzas">
                        </div>
                    </div>
                </div>
            </div>
            <div class="section-footer">
                <p class="footer-hint"><i class="ph-fill ph-info"></i>Los campos con * son obligatorios</p>
                <button type="submit" class="btn btn-primary">
                    <i class="ph-bold ph-floppy-disk"></i>
                    {{ isset($user) ? 'Guardar Cambios' : 'Registrar Usuario' }}
                </button>
            </div>
        </div>
    </form>

</div>
@endsection
