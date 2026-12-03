@extends('layouts.app')

@section('title', 'Gestión de Usuarios y Roles • Equidata')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
    <div>
        <div style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px;">
            SEGURIDAD Y CONTROL DE ACCESO
        </div>
        <h1 style="font-size: 24px; font-weight: 800; color: var(--text-dark);">Gestión de Usuarios y Asignación de Roles</h1>
        <p style="font-size: 13px; color: var(--text-muted);">
            El Administrador puede asignar y modificar los roles de cada persona que ocupa el sistema (Admin, Médico o Propietario).
        </p>
    </div>
</div>

<!-- FILTROS -->
<div class="card" style="padding: 16px; margin-bottom: 20px;">
    <form action="{{ route('usuarios.index') }}" method="GET" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="flex: 2; min-width: 260px;">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre, correo o rancho..." value="{{ request('buscar') }}">
        </div>

        <div style="flex: 1; min-width: 160px;">
            <select name="role" class="form-control">
                <option value="todos">Todos los Roles</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrador</option>
                <option value="medico" {{ request('role') === 'medico' ? 'selected' : '' }}>Médico Veterinario</option>
                <option value="propietario" {{ request('role') === 'propietario' ? 'selected' : '' }}>Propietario</option>
            </select>
        </div>

        <button type="submit" class="btn-secondary-action">
            <i class="fa-solid fa-filter"></i> Filtrar
        </button>

        @if(request()->hasAny(['buscar', 'role']))
        <a href="{{ route('usuarios.index') }}" class="btn-secondary-action" style="color: var(--red);">
            <i class="fa-solid fa-rotate-left"></i> Limpiar
        </a>
        @endif
    </form>
</div>

<!-- TABLA DE USUARIOS -->
<div class="card">
    <div class="card-header">
        <div class="card-title">Directorio de Cuentas y Privilegios</div>
        <span style="font-size: 12.5px; color: var(--text-muted);">{{ $usuarios->count() }} usuarios registrados</span>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Correo Electrónico</th>
                    <th>Rancho / Institución</th>
                    <th>Rol Actual</th>
                    <th>Permisos Asociados</th>
                    <th style="text-align: right;">Asignar Rol</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $u)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 12px;">
                            @if($u->avatar_url)
                                <img src="{{ $u->avatar_url }}" alt="Avatar" style="width: 38px; height: 38px; border-radius: 50%; object-fit: cover;">
                            @else
                                <div style="width: 38px; height: 38px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px;">
                                    {{ strtoupper(substr($u->name, 0, 2)) }}
                                </div>
                            @endif
                            <div>
                                <div style="font-weight: 800; color: var(--text-dark);">{{ $u->name }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">Registrado el {{ $u->created_at->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-size: 13px;">{{ $u->email }}</td>
                    <td style="font-size: 13px;">{{ $u->rancho ?? 'Particular' }}</td>
                    <td>
                        @if($u->role === 'admin')
                            <span class="badge badge-danger"><i class="fa-solid fa-shield-halved"></i> Administrador</span>
                        @elseif($u->role === 'medico')
                            <span class="badge badge-success"><i class="fa-solid fa-user-doctor"></i> Médico Veterinario</span>
                        @else
                            <span class="badge badge-blue"><i class="fa-solid fa-user"></i> Propietario</span>
                        @endif
                    </td>
                    <td style="font-size: 12px; color: #555;">
                        @if($u->role === 'admin')
                            Modifica todo, borra registros, asigna roles
                        @elseif($u->role === 'medico')
                            Consultas, precio, caballos, tratamientos, stock
                        @else
                            Acceso exclusivo a sus propios caballos
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <a href="{{ route('usuarios.edit_role', $u->id) }}" class="btn-primary-action" style="padding: 6px 12px; font-size: 12px;">
                            <i class="fa-solid fa-user-gear"></i> Cambiar Rol
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection