@extends('layouts.app')

@section('title', 'Gestión de Usuarios')
@section('page_title', 'Gestión de Usuarios')

@section('content')
<div>
    {{-- Page Header --}}
    <div class="page-header">
        <div class="page-header-left">
            <div class="page-eyebrow"><i class="ph-fill ph-users-three"></i> Administración</div>
            <h2 class="page-title"><i class="ph-fill ph-users-three"></i> Gestión de Usuarios</h2>
            <p class="page-subtitle">Administración de accesos y roles del sistema</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="ph-bold ph-user-plus"></i> Registrar Usuario
            </a>
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="toolbar-card">
        <form action="{{ route('admin.users.index') }}" method="GET" style="display:contents;">
            <div class="search-wrap">
                <i class="ph ph-magnifying-glass"></i>
                <input type="text" name="search" class="search-input"
                       value="{{ request('search') }}"
                       placeholder="Buscar por DNI, nombres o apellidos…">
            </div>
            <button type="submit" class="btn btn-ghost">Buscar</button>
            @if(request('search'))
                <a href="{{ route('admin.users.index') }}" class="btn btn-ghost" style="color:var(--red); border-color:rgba(192,21,42,.2);">
                    <i class="ph-bold ph-x"></i>
                </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="table-card">
        <div style="overflow-x:auto;">
            <table class="sc-table">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Identificación</th>
                        <th>Nivel de Rol</th>
                        <th style="text-align:center; width:90px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        {{-- DNI --}}
                        <td><span class="td-mono">{{ $user->dni }}</span></td>

                        {{-- Nombre + avatar --}}
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:34px; height:34px; border-radius:50%; background:var(--red-dim); color:var(--red); display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; flex-shrink:0; border:1px solid rgba(192,21,42,.2);">
                                    {{ substr($user->nombres,0,1) }}{{ substr($user->apellidos,0,1) }}
                                </div>
                                <div>
                                    <p class="td-primary">{{ $user->nombres }} {{ $user->apellidos }}</p>
                                    @if($user->cargo)
                                        <p class="td-secondary">{{ $user->cargo }}</p>
                                    @endif
                                </div>
                                @if($user->id === auth()->id())
                                    <span class="badge badge-green badge-pill" style="font-size:9px; padding:2px 7px;">TÚ</span>
                                @endif
                            </div>
                        </td>

                        {{-- Rol --}}
                        <td>
                            @php
                                $rolClass = match($user->rol) {
                                    'admin'    => 'badge-red',
                                    'operador' => 'badge-indigo',
                                    default    => 'badge-gray',
                                };
                                $rolIcon = match($user->rol) {
                                    'admin'    => 'ph-shield-star',
                                    'operador' => 'ph-headset',
                                    default    => 'ph-user',
                                };
                            @endphp
                            <span class="badge {{ $rolClass }}">
                                <i class="ph-fill {{ $rolIcon }}"></i>
                                {{ $user->rol }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td>
                            <div class="td-actions" style="justify-content:center;">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="action-btn edit" title="Editar usuario">
                                    <i class="ph-bold ph-pencil-simple"></i>
                                </a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;"
                                      onsubmit="return confirm('¿Seguro que deseas eliminar este usuario? Si tiene actas, los registros podrían quedar huérfanos.');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn delete" title="Eliminar usuario">
                                        <i class="ph-bold ph-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="ph-bold ph-users-three"></i></div>
                                <p class="empty-title">
                                    @if(request('search'))
                                        Sin resultados para "{{ request('search') }}"
                                    @else
                                        No hay usuarios registrados
                                    @endif
                                </p>
                                <p class="empty-sub">
                                    @if(request('search'))
                                        Intenta con otro parámetro de búsqueda
                                    @else
                                        Registra el primer usuario con el botón de arriba
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="pagination-wrap">
            {{ $users->links('vendor.pagination.tailwind') }}
        </div>
        @endif
    </div>
</div>
@endsection
