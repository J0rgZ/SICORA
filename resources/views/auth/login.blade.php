@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')

<style>
    /* ========================================
       LOGIN PAGE — DESIGN TOKENS
    ======================================== */
    :root {
        --red:        #C0152A;
        --red-deep:   #8A0F1D;
        --red-light:  rgba(192,21,42,.1);
        --card-r:     20px;
        --input-r:    12px;
        --trans:      0.22s cubic-bezier(.4,0,.2,1);
    }

    /* ---- Full-screen centered shell ---- */
    .login-shell {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: calc(100dvh - 60px); /* subtract topbar if shown */
        padding: 24px 16px;
    }

    /* ========================================
       CARD
    ======================================== */
    .login-card {
        display: flex;
        width: 100%;
        max-width: 960px;
        border-radius: var(--card-r);
        overflow: hidden;
        box-shadow: 0 24px 64px rgba(0,0,0,.1), 0 8px 24px rgba(0,0,0,.07);
        border: 1px solid rgba(0,0,0,.06);
        min-height: 580px;
    }
    .dark .login-card {
        border-color: rgba(255,255,255,.07);
        box-shadow: 0 24px 64px rgba(0,0,0,.4);
    }

    /* ========================================
       LEFT PANEL
    ======================================== */
    .login-panel-left {
        display: none; /* hidden on mobile */
        flex-direction: column;
        justify-content: space-between;
        padding: 48px 44px;
        background: var(--red);
        position: relative;
        overflow: hidden;
        flex: 0 0 42%;
    }
    @media (min-width: 768px) {
        .login-panel-left { display: flex; }
    }

    /* Decorative orbs */
    .orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }
    .orb-1 {
        width: 320px; height: 320px;
        top: -100px; right: -80px;
        background: radial-gradient(circle, rgba(255,255,255,.14) 0%, transparent 70%);
        animation: float 8s ease-in-out infinite;
    }
    .orb-2 {
        width: 200px; height: 200px;
        bottom: -60px; left: -40px;
        background: radial-gradient(circle, rgba(0,0,0,.2) 0%, transparent 70%);
        animation: float 11s ease-in-out infinite reverse;
    }
    .orb-3 {
        width: 120px; height: 120px;
        top: 45%; left: 60%;
        background: radial-gradient(circle, rgba(255,255,255,.08) 0%, transparent 70%);
        animation: float 6s ease-in-out infinite 2s;
    }

    /* Grid pattern overlay */
    .panel-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
        background-size: 32px 32px;
        pointer-events: none;
    }
    /* Bottom gradient fade */
    .panel-fade {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 40%;
        background: linear-gradient(to top, rgba(100,0,0,.35), transparent);
        pointer-events: none;
    }

    /* Logo box */
    .logo-box {
        width: 72px; height: 72px;
        border-radius: 16px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.2);
        backdrop-filter: blur(8px);
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 24px;
        transition: transform .4s ease, box-shadow .4s ease;
    }
    .logo-box:hover {
        transform: rotate(3deg) scale(1.05);
        box-shadow: 0 12px 32px rgba(0,0,0,.2);
    }
    .logo-box img { width: 44px; height: 44px; object-fit: contain; }

    .panel-title {
        font-size: 36px;
        font-weight: 800;
        color: #fff;
        line-height: 1.05;
        letter-spacing: -1px;
        margin-bottom: 8px;
    }
    .panel-sub {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(255,255,255,.6);
        margin-bottom: 24px;
    }
    .panel-divider {
        width: 40px; height: 3px;
        background: rgba(255,255,255,.3);
        border-radius: 99px;
        margin-bottom: 20px;
    }
    .panel-desc {
        font-size: 13.5px;
        line-height: 1.7;
        color: rgba(255,255,255,.75);
        font-weight: 400;
        max-width: 280px;
    }

    /* Role pills */
    .role-pills {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 28px;
    }
    .role-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 99px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.18);
        font-size: 11.5px;
        font-weight: 600;
        color: rgba(255,255,255,.85);
        transition: background var(--trans);
    }
    .role-pill:hover { background: rgba(255,255,255,.2); }
    .role-pill i { font-size: 13px; }

    /* Footer text */
    .panel-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: rgba(255,255,255,.4);
        font-size: 11.5px;
        font-weight: 500;
    }
    .panel-footer i { font-size: 18px; }

    /* ========================================
       RIGHT PANEL (form)
    ======================================== */
    .login-panel-right {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 40px 36px;
        background: #fff;
        position: relative;
        overflow: hidden;
    }
    .dark .login-panel-right { background: #141720; }

    @media (min-width: 1024px) {
        .login-panel-right { padding: 56px 56px; }
    }
    @media (max-width: 640px) {
        .login-panel-right { padding: 28px 20px; }
    }

    /* Subtle bg texture on form side */
    .form-bg-dots {
        position: absolute;
        top: 0; right: 0;
        width: 180px; height: 180px;
        background-image: radial-gradient(circle, rgba(192,21,42,.07) 1px, transparent 1px);
        background-size: 16px 16px;
        border-radius: 0 0 0 180px;
        pointer-events: none;
    }
    .dark .form-bg-dots {
        background-image: radial-gradient(circle, rgba(192,21,42,.12) 1px, transparent 1px);
    }

    /* Greeting */
    .form-greeting {
        margin-bottom: 32px;
    }
    .form-greeting .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: var(--red);
        margin-bottom: 8px;
    }
    .form-greeting .eyebrow span {
        width: 20px; height: 2px;
        background: var(--red);
        display: inline-block;
        border-radius: 99px;
    }
    .form-greeting h2 {
        font-size: 26px;
        font-weight: 800;
        color: #111827;
        letter-spacing: -.5px;
        line-height: 1.1;
        margin-bottom: 6px;
    }
    .dark .form-greeting h2 { color: #f3f4f6; }
    .form-greeting p {
        font-size: 13px;
        color: #6b7280;
        font-weight: 400;
        line-height: 1.6;
    }
    .dark .form-greeting p { color: #6b7280; }

    /* ========================================
       ERROR BANNER
    ======================================== */
    .error-banner {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 12px;
        background: #fff5f5;
        border: 1px solid #fecaca;
        border-left: 3px solid var(--red);
        margin-bottom: 22px;
        animation: slideDown .3s ease;
    }
    .dark .error-banner {
        background: rgba(192,21,42,.1);
        border-color: rgba(192,21,42,.3);
        border-left-color: var(--red);
    }
    .error-banner .err-icon {
        width: 30px; height: 30px;
        border-radius: 8px;
        background: #fee2e2;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        color: var(--red);
        font-size: 16px;
    }
    .dark .error-banner .err-icon { background: rgba(192,21,42,.2); }
    .error-banner .err-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #991b1b;
        margin-bottom: 2px;
    }
    .dark .error-banner .err-title { color: #fca5a5; }
    .error-banner .err-msg {
        font-size: 12px;
        color: #7f1d1d;
        font-weight: 400;
        line-height: 1.5;
    }
    .dark .error-banner .err-msg { color: #fca5a5; }
    .error-banner .err-close {
        margin-left: auto;
        background: none; border: none;
        color: #d1d5db; cursor: pointer;
        padding: 2px; border-radius: 6px;
        flex-shrink: 0;
        transition: color var(--trans);
    }
    .error-banner .err-close:hover { color: #6b7280; }

    /* ========================================
       INPUT FIELDS
    ======================================== */
    .field-group {
        margin-bottom: 18px;
    }
    .field-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 8px;
    }
    .field-label label {
        font-size: 12.5px;
        font-weight: 700;
        color: #374151;
        letter-spacing: .1px;
    }
    .dark .field-label label { color: #9ca3af; }

    .input-wrap {
        position: relative;
    }
    .input-icon {
        position: absolute;
        left: 14px; top: 50%; transform: translateY(-50%);
        color: #9ca3af;
        font-size: 18px;
        pointer-events: none;
        transition: color var(--trans);
        z-index: 1;
    }
    .input-wrap:focus-within .input-icon { color: var(--red); }

    .form-input {
        width: 100%;
        padding: 12px 14px 12px 44px;
        border: 1.5px solid #e5e7eb;
        border-radius: var(--input-r);
        background: #f9fafb;
        font-size: 14px;
        font-weight: 500;
        color: #111827;
        font-family: 'DM Sans', sans-serif;
        transition: border-color var(--trans), background var(--trans), box-shadow var(--trans);
        outline: none;
        -webkit-appearance: none;
    }
    .dark .form-input {
        background: #1c2130;
        border-color: rgba(255,255,255,.1);
        color: #e2e5ec;
    }
    .form-input::placeholder { color: #c4c9d4; font-weight: 400; }
    .dark .form-input::placeholder { color: #4b5563; }

    .form-input:focus {
        border-color: var(--red);
        background: #fff;
        box-shadow: 0 0 0 3px rgba(192,21,42,.1);
    }
    .dark .form-input:focus {
        background: #1c2130;
        box-shadow: 0 0 0 3px rgba(192,21,42,.2);
    }
    .form-input.has-error {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239,68,68,.1);
    }

    /* Captcha display */
    .captcha-display {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 3px 10px;
        border-radius: 8px;
        background: #f3f4f6;
        border: 1.5px dashed #d1d5db;
        font-family: 'DM Mono', monospace;
        font-size: 15px;
        font-weight: 700;
        color: #1a1d23;
        letter-spacing: 4px;
        user-select: none;
    }
    .dark .captcha-display {
        background: rgba(255,255,255,.06);
        border-color: rgba(255,255,255,.15);
        color: #e2e5ec;
    }

    /* Password toggle */
    .pw-toggle {
        position: absolute;
        right: 12px; top: 50%; transform: translateY(-50%);
        background: none; border: none;
        color: #9ca3af; cursor: pointer;
        font-size: 18px;
        padding: 4px;
        transition: color var(--trans);
        z-index: 1;
    }
    .pw-toggle:hover { color: var(--red); }

    /* ========================================
       SUBMIT BUTTON
    ======================================== */
    .btn-submit {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 24px;
        border-radius: var(--input-r);
        border: none;
        background: var(--red);
        color: #fff;
        font-size: 14.5px;
        font-weight: 700;
        font-family: 'DM Sans', sans-serif;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: background var(--trans), transform var(--trans), box-shadow var(--trans);
        margin-top: 24px;
        box-shadow: 0 6px 20px rgba(192,21,42,.35);
        letter-spacing: .2px;
    }
    .btn-submit::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,.15) 0%, transparent 60%);
        pointer-events: none;
    }
    /* Ripple overlay */
    .btn-submit::after {
        content: '';
        position: absolute;
        width: 0; height: 0;
        background: rgba(255,255,255,.25);
        border-radius: 50%;
        top: 50%; left: 50%;
        transform: translate(-50%,-50%);
        transition: width .5s ease, height .5s ease, opacity .5s ease;
        opacity: 0;
    }
    .btn-submit:active::after {
        width: 300px; height: 300px;
        opacity: 0;
    }
    .btn-submit:hover:not(:disabled) {
        background: var(--red-deep);
        transform: translateY(-2px);
        box-shadow: 0 10px 28px rgba(192,21,42,.4);
    }
    .btn-submit:disabled {
        opacity: .75;
        cursor: not-allowed;
        transform: none;
    }
    .btn-submit .btn-text { transition: opacity .2s; }
    .btn-submit .btn-loading { display: none; }
    .btn-submit.is-loading .btn-text { display: none; }
    .btn-submit.is-loading .btn-loading { display: flex; align-items: center; gap: 8px; }

    /* Spinner */
    @keyframes spin { to { transform: rotate(360deg); } }
    .spinner { animation: spin .7s linear infinite; }

    /* Arrow animation */
    .btn-arrow { transition: transform .2s ease; }
    .btn-submit:hover .btn-arrow { transform: translateX(4px); }

    /* ========================================
       FORM FOOTER
    ======================================== */
    .form-footer {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid #f3f4f6;
        font-size: 11.5px;
        color: #9ca3af;
        font-weight: 500;
    }
    .dark .form-footer { border-top-color: rgba(255,255,255,.06); }
    .form-footer i { font-size: 16px; color: #22c55e; }

    /* ========================================
       ANIMATIONS
    ======================================== */
    @keyframes float {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-16px) scale(1.03); }
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-8px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes scaleIn {
        from { opacity: 0; transform: scale(.96); }
        to   { opacity: 1; transform: scale(1); }
    }

    /* Staggered field entrance */
    .field-group { animation: fadeInUp .4s ease both; }
    .field-group:nth-child(1) { animation-delay: .05s; }
    .field-group:nth-child(2) { animation-delay: .12s; }
    .field-group:nth-child(3) { animation-delay: .19s; }
    .btn-submit { animation: fadeInUp .4s ease .26s both; }

    .login-card { animation: scaleIn .45s cubic-bezier(.16,1,.3,1) both; }

    /* Input shake on error */
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        20%       { transform: translateX(-6px); }
        40%       { transform: translateX(6px); }
        60%       { transform: translateX(-4px); }
        80%       { transform: translateX(4px); }
    }
    .shake { animation: shake .4s ease; }
</style>

{{-- Alpine state --}}
<div class="login-shell"
     x-data="{
         hasError: {{ $errors->any() ? 'true' : 'false' }},
         errorMsg: @js($errors->first() ?? ''),
         isLoading: false,
         showPass: false,
         shaking: false,
         triggerShake() {
             this.shaking = true;
             setTimeout(() => this.shaking = false, 450);
         }
     }"
     x-init="if (hasError) { $nextTick(() => triggerShake()); }">

    <div class="login-card">

        {{-- ========================
             LEFT PANEL
        ========================= --}}
        <div class="login-panel-left">
            <div class="orb orb-1"></div>
            <div class="orb orb-2"></div>
            <div class="orb orb-3"></div>
            <div class="panel-grid"></div>
            <div class="panel-fade"></div>

            {{-- Top content --}}
            <div style="position:relative; z-index:2;">
                <div class="logo-box">
                    <img src="{{ asset('assets/logo.png') }}" alt="GORE Tacna"
                         onerror="this.outerHTML='<i class=\'ph-fill ph-shield-check\' style=\'color:#fff;font-size:32px\'></i>'">
                </div>

                <h1 class="panel-title">SICORA</h1>
                <p class="panel-sub">Sistema de Control de Radios</p>
                <div class="panel-divider"></div>
                <p class="panel-desc">
                    Plataforma oficial del Gobierno Regional de Tacna para la gestión patrimonial, préstamos y estado operativo de equipos de comunicación.
                </p>

                <div class="role-pills">
                    <span class="role-pill"><i class="ph-fill ph-shield-star"></i> Administrador</span>
                    <span class="role-pill"><i class="ph-fill ph-headset"></i> Operador</span>
                    <span class="role-pill"><i class="ph-fill ph-user"></i> Usuario</span>
                </div>
            </div>

            {{-- Bottom --}}
            <div class="panel-footer" style="position:relative; z-index:2;">
                <span style="font-style:italic;">"La que mira de frente al mañana"</span>
                <i class="ph-fill ph-check-badge"></i>
            </div>
        </div>

        {{-- ========================
             RIGHT PANEL (form)
        ========================= --}}
        <div class="login-panel-right">
            <div class="form-bg-dots"></div>

            {{-- Greeting --}}
            <div class="form-greeting" style="position:relative; z-index:1;">
                <div class="eyebrow">
                    <span></span>
                    GORE TACNA
                </div>
                <h2>Bienvenido de vuelta</h2>
                <p>Ingresa tus credenciales para acceder a la plataforma institucional.</p>
            </div>

            {{-- Error banner --}}
            <div class="error-banner" x-show="hasError" x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                 style="display:none; position:relative; z-index:1;">
                <div class="err-icon">
                    <i class="ph-fill ph-warning-circle"></i>
                </div>
                <div style="flex:1; min-width:0;">
                    <p class="err-title">Credenciales incorrectas</p>
                    <p class="err-msg" x-text="errorMsg"></p>
                </div>
                <button class="err-close" @click="hasError = false" title="Cerrar">
                    <i class="ph ph-x" style="font-size:15px;"></i>
                </button>
            </div>

            {{-- FORM --}}
            <form method="POST" action="{{ route('login') }}"
                  style="position:relative; z-index:1;"
                  @submit.prevent="
                      if (!isLoading) {
                          isLoading = true;
                          hasError = false;
                          $el.submit();
                      }
                  ">
                @csrf

                {{-- DNI --}}
                <div class="field-group" :class="{ 'shake': shaking && hasError }">
                    <div class="field-label">
                        <label for="dni">Documento de Identidad (DNI)</label>
                    </div>
                    <div class="input-wrap">
                        <i class="ph-fill ph-identification-card input-icon"></i>
                        <input id="dni" name="dni" type="text"
                               inputmode="numeric" maxlength="8"
                               class="form-input {{ $errors->any() ? 'has-error' : '' }}"
                               placeholder="Ej. 71475177"
                               value="{{ old('dni') }}"
                               autocomplete="dni" autofocus
                               @input="this.value = this.value.replace(/[^0-9]/g,'').substring(0,8)">
                    </div>
                </div>

                {{-- PASSWORD --}}
                <div class="field-group" :class="{ 'shake': shaking && hasError }">
                    <div class="field-label">
                        <label for="password">Contraseña de Acceso</label>
                    </div>
                    <div class="input-wrap">
                        <i class="ph-fill ph-lock-key input-icon"></i>
                        <input id="password" name="password"
                               :type="showPass ? 'text' : 'password'"
                               class="form-input {{ $errors->any() ? 'has-error' : '' }}"
                               placeholder="••••••••"
                               autocomplete="current-password"
                               style="padding-right: 44px; letter-spacing: 2px; font-family: 'DM Mono', monospace;">
                        <button type="button" class="pw-toggle" @click="showPass = !showPass"
                                :title="showPass ? 'Ocultar' : 'Mostrar'">
                            <i class="ph" :class="showPass ? 'ph-eye-slash' : 'ph-eye'"></i>
                        </button>
                    </div>
                </div>

                {{-- CAPTCHA --}}
                <div class="field-group" :class="{ 'shake': shaking && hasError }">
                    <div class="field-label">
                        <label for="captcha">Código de Seguridad</label>
                        <span class="captcha-display">{{ $captcha ?? session('login_captcha') }}</span>
                    </div>
                    <div class="input-wrap">
                        <i class="ph-fill ph-shield-check input-icon"></i>
                        <input id="captcha" name="captcha" type="text"
                               inputmode="numeric" maxlength="4"
                               class="form-input {{ $errors->any() ? 'has-error' : '' }}"
                               placeholder="Escribe el código"
                               style="letter-spacing: 4px; font-family: 'DM Mono', monospace; font-size: 15px;">
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-submit" :class="{ 'is-loading': isLoading }" :disabled="isLoading">
                    <span class="btn-text">
                        Ingresar al sistema
                        <i class="ph-bold ph-arrow-right btn-arrow" style="font-size:16px;"></i>
                    </span>
                    <span class="btn-loading">
                        <i class="ph-bold ph-circle-notch spinner" style="font-size:18px;"></i>
                        Verificando credenciales…
                    </span>
                </button>

            </form>

            {{-- Footer --}}
            <div class="form-footer">
                <i class="ph-fill ph-shield-check"></i>
                <span>&copy; {{ date('Y') }} OTI — Plataforma Segura | GORE Tacna</span>
            </div>
        </div>

    </div>
</div>

<script>
    // Auto-dismiss error after 6s
    document.addEventListener('DOMContentLoaded', () => {
        const hasError = {{ $errors->any() ? 'true' : 'false' }};
        if (hasError) {
            setTimeout(() => {
                const banner = document.querySelector('.error-banner');
                if (banner) {
                    // Trigger Alpine hide via custom event
                    banner.dispatchEvent(new CustomEvent('dismiss'));
                }
            }, 6000);
        }

        // DNI: auto-advance to password on 8 digits
        const dniInput = document.getElementById('dni');
        const pwInput  = document.getElementById('password');
        if (dniInput && pwInput) {
            dniInput.addEventListener('input', () => {
                if (dniInput.value.length === 8) {
                    setTimeout(() => pwInput.focus(), 60);
                }
            });
        }
    });
</script>

@endsection