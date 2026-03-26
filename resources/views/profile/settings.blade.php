@extends('layouts.app')

@section('title', 'Mi Perfil')
@section('page_title', 'Mi Perfil y Configuración')

@section('content')

<style>
    /* ========================================
       PROFILE PAGE — design tokens from layout
    ======================================== */
    :root {
        --red:       #C0152A;
        --red-deep:  #8A0F1D;
        --red-dim:   rgba(192,21,42,.09);
        --trans:     0.2s cubic-bezier(.4,0,.2,1);
        --radius:    12px;
        --radius-sm: 8px;
    }

    .profile-wrap {
        max-width: 720px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* ========================================
       PAGE HEADER
    ======================================== */
    .page-header-left { margin-bottom: 4px; }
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

    /* ========================================
       HERO / AVATAR CARD
    ======================================== */
    .hero-card {
        background: #fff;
        border: 1px solid rgba(0,0,0,.07);
        border-radius: var(--radius);
        overflow: hidden;
        position: relative;
    }
    .dark .hero-card {
        background: #141720;
        border-color: rgba(255,255,255,.07);
    }

    .hero-banner {
        height: 80px;
        background: var(--red);
        position: relative;
        overflow: hidden;
    }
    /* grid pattern */
    .hero-banner::before {
        content: '';
        position: absolute; inset: 0;
        background-image:
            linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px);
        background-size: 24px 24px;
    }
    /* orb */
    .hero-banner::after {
        content: '';
        position: absolute;
        width: 200px; height: 200px;
        top: -80px; right: -40px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255,255,255,.15) 0%, transparent 70%);
    }

    .hero-body {
        padding: 0 22px 20px;
        display: flex;
        align-items: flex-end;
        gap: 16px;
        margin-top: -28px;
        position: relative;
        flex-wrap: wrap;
    }

    .hero-avatar {
        width: 64px; height: 64px;
        border-radius: 16px;
        background: var(--red);
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        border: 3px solid #fff;
        flex-shrink: 0;
        letter-spacing: .5px;
        box-shadow: 0 4px 16px rgba(192,21,42,.3);
        position: relative;
        z-index: 1;
    }
    .dark .hero-avatar { border-color: #141720; }

    .hero-info {
        padding-top: 32px;
        flex: 1;
        min-width: 160px;
    }
    .hero-name {
        font-size: 16px;
        font-weight: 800;
        color: #111827;
        line-height: 1.2;
    }
    .dark .hero-name { color: #f3f4f6; }
    .hero-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 4px;
        flex-wrap: wrap;
    }

    .role-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .8px;
        text-transform: uppercase;
    }
    .role-badge i { font-size: 11px; }
    .role-admin   { background: var(--red-dim); color: var(--red); border: 1px solid rgba(192,21,42,.2); }
    .role-operador { background: rgba(79,70,229,.09); color: #4338ca; border: 1px solid rgba(79,70,229,.2); }
    .role-usuario { background: #f3f4f6; color: #374151; border: 1px solid #e5e7eb; }
    .dark .role-usuario { background: rgba(255,255,255,.06); color: #9ca3af; border-color: rgba(255,255,255,.1); }

    .hero-cargo {
        font-size: 12px;
        color: #6b7280;
        font-weight: 400;
    }

    /* ========================================
       SECTION CARDS
    ======================================== */
    .section-card {
        background: #fff;
        border: 1px solid rgba(0,0,0,.07);
        border-radius: var(--radius);
        overflow: hidden;
        animation: fadeUp .35s ease both;
    }
    .dark .section-card {
        background: #141720;
        border-color: rgba(255,255,255,.07);
    }
    .section-card:nth-child(2) { animation-delay: .05s; }
    .section-card:nth-child(3) { animation-delay: .1s; }
    .section-card:nth-child(4) { animation-delay: .15s; }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 20px;
        border-bottom: 1px solid #f3f4f6;
    }
    .dark .section-header { border-bottom-color: rgba(255,255,255,.06); }

    .section-icon {
        width: 34px; height: 34px;
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .section-icon.red    { background: var(--red-dim); color: var(--red); }
    .section-icon.gray   { background: #f3f4f6; color: #6b7280; }
    .section-icon.dark-icon { background: rgba(55,65,81,.1); color: #374151; }
    .dark .section-icon.gray { background: rgba(255,255,255,.06); color: #6b7280; }
    .dark .section-icon.dark-icon { background: rgba(255,255,255,.08); color: #9ca3af; }

    .section-title {
        font-size: 13px;
        font-weight: 800;
        color: #111827;
        letter-spacing: .1px;
    }
    .dark .section-title { color: #f3f4f6; }
    .section-sub {
        font-size: 11.5px;
        color: #9ca3af;
        margin-top: 1px;
    }

    .section-body { padding: 20px; }

    /* ========================================
       FORM INPUTS
    ======================================== */
    .field-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 16px;
    }
    @media (max-width: 560px) {
        .field-grid { grid-template-columns: 1fr; gap: 12px; }
    }
    .field-grid.cols-1 { grid-template-columns: 1fr; }

    .field-group { display: flex; flex-direction: column; }
    .field-label {
        font-size: 11.5px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 5px;
        letter-spacing: .1px;
    }
    .dark .field-label { color: #9ca3af; }
    .field-label .optional {
        font-size: 10px;
        font-weight: 500;
        color: #c4c9d4;
    }

    .input-wrap { position: relative; }
    .input-icon {
        position: absolute;
        left: 12px; top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 17px;
        pointer-events: none;
        transition: color var(--trans);
    }
    .input-wrap:focus-within .input-icon { color: var(--red); }

    .form-input {
        width: 100%;
        padding: 10px 12px 10px 40px;
        border: 1.5px solid #e5e7eb;
        border-radius: var(--radius-sm);
        background: #f9fafb;
        font-size: 13.5px;
        font-weight: 500;
        color: #111827;
        font-family: 'DM Sans', sans-serif;
        transition: border-color var(--trans), background var(--trans), box-shadow var(--trans);
        outline: none;
    }
    .dark .form-input {
        background: #1c2130;
        border-color: rgba(255,255,255,.1);
        color: #e2e5ec;
    }
    .form-input::placeholder { color: #d1d5db; font-weight: 400; }
    .dark .form-input::placeholder { color: #374151; }
    .form-input:focus {
        border-color: var(--red);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(192,21,42,.1);
    }
    .dark .form-input:focus {
        background: #1c2130;
        box-shadow: 0 0 0 3px rgba(192,21,42,.18);
    }
    .form-input.no-icon { padding-left: 12px; }
    .form-input.has-error {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239,68,68,.1);
    }

    /* Password toggle */
    .pw-toggle {
        position: absolute;
        right: 10px; top: 50%; transform: translateY(-50%);
        background: none; border: none;
        color: #9ca3af; cursor: pointer;
        font-size: 17px; padding: 4px;
        transition: color var(--trans);
    }
    .pw-toggle:hover { color: var(--red); }

    /* Inline field error */
    .field-error {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-top: 5px;
        font-size: 11.5px;
        font-weight: 600;
        color: #dc2626;
        animation: slideDown .2s ease;
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-4px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .field-error i { font-size: 13px; flex-shrink: 0; }

    /* ========================================
       PASSWORD STRENGTH METER
    ======================================== */
    .strength-wrap { margin-top: 6px; }
    .strength-bar-bg {
        height: 3px;
        background: #f3f4f6;
        border-radius: 99px;
        overflow: hidden;
        margin-bottom: 4px;
    }
    .dark .strength-bar-bg { background: rgba(255,255,255,.08); }
    .strength-bar {
        height: 100%;
        border-radius: 99px;
        width: 0%;
        transition: width .4s ease, background .4s ease;
    }
    .strength-label {
        font-size: 10.5px;
        font-weight: 600;
        color: #9ca3af;
        text-align: right;
    }

    /* ========================================
       SECTION FOOTER (buttons)
    ======================================== */
    .section-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        border-top: 1px solid #f3f4f6;
        background: #fafafa;
        gap: 12px;
        flex-wrap: wrap;
    }
    .dark .section-footer {
        border-top-color: rgba(255,255,255,.06);
        background: rgba(255,255,255,.02);
    }

    .footer-hint {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        color: #9ca3af;
        font-weight: 400;
    }
    .footer-hint i { font-size: 14px; color: #d1d5db; }
    .dark .footer-hint i { color: #374151; }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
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

    .btn-primary {
        background: var(--red);
        color: #fff;
        box-shadow: 0 2px 8px rgba(192,21,42,.3);
    }
    .btn-primary:hover { background: var(--red-deep); box-shadow: 0 4px 14px rgba(192,21,42,.4); }

    .btn-dark {
        background: #1f2937;
        color: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,.15);
    }
    .btn-dark:hover { background: #111827; box-shadow: 0 4px 14px rgba(0,0,0,.25); }
    .dark .btn-dark { background: #374151; }
    .dark .btn-dark:hover { background: #4b5563; }

    /* ========================================
       READ-ONLY INFO CARD
    ======================================== */
    .readonly-card {
        background: #f9fafb;
        border: 1px solid rgba(0,0,0,.06);
        border-radius: var(--radius);
        padding: 18px 20px;
    }
    .dark .readonly-card {
        background: rgba(255,255,255,.03);
        border-color: rgba(255,255,255,.06);
    }

    .readonly-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    @media (max-width: 480px) {
        .readonly-grid { grid-template-columns: 1fr; gap: 12px; }
    }

    .readonly-item-label {
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #9ca3af;
        margin-bottom: 5px;
    }
    .readonly-item-val {
        font-size: 13.5px;
        font-weight: 700;
        color: #111827;
        font-family: 'DM Mono', monospace;
    }
    .dark .readonly-item-val { color: #e2e5ec; }

    .readonly-divider {
        width: 1px;
        background: #e5e7eb;
        align-self: stretch;
    }
    .dark .readonly-divider { background: rgba(255,255,255,.07); }

    /* Role badge reuse */
    .badge-sm {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .6px;
        text-transform: uppercase;
    }
</style>

<div class="profile-wrap">

    {{-- ========================
         PAGE HEADER
    ========================= --}}
    <div class="page-header-left">
        <div class="page-eyebrow">
            <i class="ph-fill ph-user-circle-gear" style="font-size:13px;"></i>
            Mi cuenta
        </div>
        <h2 class="page-title">
            <i class="ph-fill ph-user-circle-gear"></i>
            Perfil y Configuración
        </h2>
        <p class="page-subtitle">Actualiza tus datos personales y gestiona el acceso a tu cuenta</p>
    </div>

    {{-- ========================
         HERO / AVATAR CARD
    ========================= --}}
    <div class="hero-card">
        <div class="hero-banner"></div>
        <div class="hero-body">
            <div class="hero-avatar">
                {{ substr($user->nombres, 0, 1) }}{{ substr($user->apellidos, 0, 1) }}
            </div>
            <div class="hero-info">
                <p class="hero-name">{{ $user->nombres }} {{ $user->apellidos }}</p>
                <div class="hero-meta">
                    @php
                        $roleClass = match($user->rol) {
                            'admin'    => 'role-admin',
                            'operador' => 'role-operador',
                            default    => 'role-usuario',
                        };
                        $roleIcon = match($user->rol) {
                            'admin'    => 'ph-shield-star',
                            'operador' => 'ph-headset',
                            default    => 'ph-user',
                        };
                    @endphp
                    <span class="role-badge {{ $roleClass }}">
                        <i class="ph-fill {{ $roleIcon }}"></i>
                        {{ ucfirst($user->rol) }}
                    </span>
                    @if($user->cargo)
                        <span class="hero-cargo">{{ $user->cargo }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ========================
         PERSONAL INFO FORM
    ========================= --}}
    <div class="section-card">
        <div class="section-header">
            <div class="section-icon red"><i class="ph-fill ph-note-pencil"></i></div>
            <div>
                <p class="section-title">Información Personal</p>
                <p class="section-sub">Nombres, apellidos y datos de contacto</p>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            <div class="section-body">
                <div class="field-grid">
                    {{-- Nombres --}}
                    <div class="field-group">
                        <label class="field-label" for="nombres">Nombres</label>
                        <div class="input-wrap">
                            <i class="ph-fill ph-user input-icon"></i>
                            <input type="text" id="nombres" name="nombres"
                                   class="form-input {{ $errors->has('nombres') ? 'has-error' : '' }}"
                                   value="{{ old('nombres', $user->nombres) }}" required
                                   placeholder="Ej. Juan Carlos">
                        </div>
                        @error('nombres')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Apellidos --}}
                    <div class="field-group">
                        <label class="field-label" for="apellidos">Apellidos</label>
                        <div class="input-wrap">
                            <i class="ph-fill ph-user input-icon"></i>
                            <input type="text" id="apellidos" name="apellidos"
                                   class="form-input {{ $errors->has('apellidos') ? 'has-error' : '' }}"
                                   value="{{ old('apellidos', $user->apellidos) }}" required
                                   placeholder="Ej. Flores Quispe">
                        </div>
                        @error('apellidos')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Celular --}}
                    <div class="field-group">
                        <label class="field-label" for="celular">
                            Celular
                            <span class="optional">Opcional</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph-fill ph-phone input-icon"></i>
                            <input type="tel" id="celular" name="celular"
                                   class="form-input"
                                   value="{{ old('celular', $user->celular) }}"
                                   placeholder="Ej. 951 234 567">
                        </div>
                    </div>

                    {{-- Cargo --}}
                    <div class="field-group">
                        <label class="field-label" for="cargo">
                            Cargo
                            <span class="optional">Opcional</span>
                        </label>
                        <div class="input-wrap">
                            <i class="ph-fill ph-briefcase input-icon"></i>
                            <input type="text" id="cargo" name="cargo"
                                   class="form-input"
                                   value="{{ old('cargo', $user->cargo) }}"
                                   placeholder="Ej. Director de Finanzas">
                        </div>
                    </div>
                </div>
            </div>

            <div class="section-footer">
                <p class="footer-hint">
                    <i class="ph-fill ph-info"></i>
                    Los cambios se reflejan de inmediato en el sistema
                </p>
                <button type="submit" class="btn btn-primary">
                    <i class="ph-bold ph-floppy-disk"></i>
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>

    {{-- ========================
         CHANGE PASSWORD FORM
    ========================= --}}
    <div class="section-card" x-data="{
        showCurrent: false,
        showNew: false,
        showConfirm: false,
        newPw: '',
        get strength() {
            const v = this.newPw;
            if (!v) return 0;
            let s = 0;
            if (v.length >= 6)  s++;
            if (v.length >= 10) s++;
            if (/[A-Z]/.test(v)) s++;
            if (/[0-9]/.test(v)) s++;
            if (/[^A-Za-z0-9]/.test(v)) s++;
            return s;
        },
        get strengthLabel() {
            return ['', 'Muy débil', 'Débil', 'Regular', 'Buena', 'Excelente'][this.strength];
        },
        get strengthColor() {
            return ['', '#ef4444', '#f97316', '#eab308', '#22c55e', '#16a34a'][this.strength];
        },
        get strengthWidth() {
            return (this.strength / 5 * 100) + '%';
        }
    }">
        <div class="section-header">
            <div class="section-icon dark-icon"><i class="ph-fill ph-lock-key"></i></div>
            <div>
                <p class="section-title">Cambiar Contraseña</p>
                <p class="section-sub">Actualiza tu contraseña de acceso al sistema</p>
            </div>
        </div>

        <form action="{{ route('profile.password') }}" method="POST">
            @csrf
            <div class="section-body">

                {{-- Current password --}}
                <div class="field-group" style="margin-bottom:16px;">
                    <label class="field-label" for="current_password">Contraseña Actual</label>
                    <div class="input-wrap">
                        <i class="ph-fill ph-lock input-icon"></i>
                        <input :type="showCurrent ? 'text' : 'password'"
                               id="current_password" name="current_password"
                               class="form-input {{ $errors->has('current_password') ? 'has-error' : '' }}"
                               placeholder="Tu contraseña actual"
                               style="padding-right:40px;"
                               required>
                        <button type="button" class="pw-toggle" @click="showCurrent = !showCurrent"
                                :title="showCurrent ? 'Ocultar' : 'Mostrar'">
                            <i class="ph" :class="showCurrent ? 'ph-eye-slash' : 'ph-eye'"></i>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div class="field-grid">
                    {{-- New password --}}
                    <div class="field-group">
                        <label class="field-label" for="password">Nueva Contraseña</label>
                        <div class="input-wrap">
                            <i class="ph-fill ph-lock-open input-icon"></i>
                            <input :type="showNew ? 'text' : 'password'"
                                   id="password" name="password"
                                   class="form-input {{ $errors->has('password') ? 'has-error' : '' }}"
                                   placeholder="Mín. 6 caracteres"
                                   style="padding-right:40px;"
                                   x-model="newPw"
                                   required>
                            <button type="button" class="pw-toggle" @click="showNew = !showNew">
                                <i class="ph" :class="showNew ? 'ph-eye-slash' : 'ph-eye'"></i>
                            </button>
                        </div>
                        {{-- Strength meter --}}
                        <div class="strength-wrap" x-show="newPw.length > 0">
                            <div class="strength-bar-bg">
                                <div class="strength-bar"
                                     :style="'width:' + strengthWidth + '; background:' + strengthColor"></div>
                            </div>
                            <p class="strength-label" :style="'color:' + strengthColor" x-text="strengthLabel"></p>
                        </div>
                        @error('password')
                            <p class="field-error"><i class="ph-fill ph-warning-circle"></i>{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm password --}}
                    <div class="field-group">
                        <label class="field-label" for="password_confirmation">Confirmar Contraseña</label>
                        <div class="input-wrap">
                            <i class="ph-fill ph-lock-open input-icon"></i>
                            <input :type="showConfirm ? 'text' : 'password'"
                                   id="password_confirmation" name="password_confirmation"
                                   class="form-input"
                                   placeholder="Repite la nueva contraseña"
                                   style="padding-right:40px;"
                                   required>
                            <button type="button" class="pw-toggle" @click="showConfirm = !showConfirm">
                                <i class="ph" :class="showConfirm ? 'ph-eye-slash' : 'ph-eye'"></i>
                            </button>
                        </div>
                    </div>
                </div>

            </div>

            <div class="section-footer">
                <p class="footer-hint">
                    <i class="ph-fill ph-shield-check"></i>
                    Mínimo 6 caracteres. No compartas tu contraseña.
                </p>
                <button type="submit" class="btn btn-dark">
                    <i class="ph-bold ph-key"></i>
                    Actualizar contraseña
                </button>
            </div>
        </form>
    </div>

    {{-- ========================
         READONLY ACCOUNT INFO
    ========================= --}}
    <div class="readonly-card">
        <div style="display:flex; align-items:center; gap:8px; margin-bottom:14px;">
            <i class="ph-fill ph-identification-card" style="font-size:16px; color:#9ca3af;"></i>
            <span style="font-size:10.5px; font-weight:700; letter-spacing:1px; text-transform:uppercase; color:#9ca3af;">
                Datos de Cuenta — Solo lectura
            </span>
        </div>

        <div class="readonly-grid">
            <div>
                <p class="readonly-item-label">DNI / Usuario</p>
                <p class="readonly-item-val">{{ $user->dni }}</p>
            </div>

            <div>
                <p class="readonly-item-label">Nivel de Acceso</p>
                @php
                    $badgeClass = match($user->rol) {
                        'admin'    => 'background:var(--red-dim); color:var(--red); border:1px solid rgba(192,21,42,.2)',
                        'operador' => 'background:rgba(79,70,229,.09); color:#4338ca; border:1px solid rgba(79,70,229,.2)',
                        default    => 'background:#f3f4f6; color:#374151; border:1px solid #e5e7eb',
                    };
                @endphp
                <span class="badge-sm" style="{{ $badgeClass }}">
                    <i class="ph-fill {{ $roleIcon }}" style="font-size:11px;"></i>
                    {{ ucfirst($user->rol) }}
                </span>
            </div>

            <div>
                <p class="readonly-item-label">Miembro desde</p>
                <p class="readonly-item-val" style="font-size:13px;">
                    {{ $user->created_at->format('d/m/Y') }}
                </p>
            </div>
        </div>
    </div>

</div>{{-- /profile-wrap --}}

@endsection