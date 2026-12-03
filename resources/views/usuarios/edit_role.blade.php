@extends('layouts.app')

@section('title', 'Asignar Rol • ' . $usuario->name)

@section('content')
<div style="max-width: 650px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 800; color: var(--text-dark);">Asignar Rol de Usuario</h1>
            <p style="font-size: 13px; color: var(--text-muted);">Definir nivel de acceso y permisos para {{ $usuario->name }}</p>
        </div>
        <a href="{{ route('usuarios.index') }}" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left"></i> Volver a Usuarios
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div style="display: flex; align-items: center; gap: 16px; background: #FAF9F7; border-radius: 12px; padding: 16px; margin-bottom: 24px;">
                @if($usuario->avatar_url)
                    <img src="{{ $usuario->avatar_url }}" alt="Avatar" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                @else
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px;">
                        {{ strtoupper(substr($usuario->name, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <h3 style="font-size: 16px; font-weight: 800;">{{ $usuario->name }}</h3>
                    <div style="font-size: 12.5px; color: var(--text-muted);">{{ $usuario->email }} • {{ $usuario->rancho ?? 'Particular' }}</div>
                    <div style="font-size: 12px; color: var(--primary); font-weight: 700; margin-top: 2px;">Rol actual: {{ strtoupper($usuario->role) }}</div>
                </div>
            </div>

            <form action="{{ route('usuarios.update_role', $usuario->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" style="font-size: 14px;">Seleccione el Nuevo Rol *</label>
                    
                    <div style="display: grid; gap: 12px; margin-top: 8px;">
                        <label style="display: flex; align-items: flex-start; gap: 12px; background: #FFF; border: 1.5px solid var(--border); padding: 14px; border-radius: 12px; cursor: pointer;">
                            <input type="radio" name="role" value="admin" {{ $usuario->role === 'admin' ? 'checked' : '' }} style="margin-top: 4px;">
                            <div>
                                <div style="font-weight: 800; font-size: 14px; color: var(--red);">Administrador General</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                                    Control total de la plataforma Equidata: puede modificar todo, dar de baja registros y asignar roles a otros usuarios.
                                </div>
                            </div>
                        </label>

                        <label style="display: flex; align-items: flex-start; gap: 12px; background: #FFF; border: 1.5px solid var(--border); padding: 14px; border-radius: 12px; cursor: pointer;">
                            <input type="radio" name="role" value="medico" {{ $usuario->role === 'medico' ? 'checked' : '' }} style="margin-top: 4px;">
                            <div>
                                <div style="font-weight: 800; font-size: 14px; color: var(--green);">Médico Veterinario</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                                    Atención clínica: puede registrar consultas, asignar el precio del servicio, dar de alta caballos, prescribir tratamientos y gestionar el stock de medicamentos.
                                </div>
                            </div>
                        </label>

                        <label style="display: flex; align-items: flex-start; gap: 12px; background: #FFF; border: 1.5px solid var(--border); padding: 14px; border-radius: 12px; cursor: pointer;">
                            <input type="radio" name="role" value="propietario" {{ $usuario->role === 'propietario' ? 'checked' : '' }} style="margin-top: 4px;">
                            <div>
                                <div style="font-weight: 800; font-size: 14px; color: var(--blue);">Propietario / Cliente</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                                    Acceso restringido: únicamente puede ver los expedientes e historial médico de sus propios caballos. Privacidad garantizada.
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 18px;">
                    <label class="form-label">Cédula Profesional (Aplica si se asigna Médico)</label>
                    <input type="text" name="cedula" class="form-control" value="{{ old('cedula', $usuario->cedula) }}" placeholder="Ej. 849201">
                </div>

                <div style="margin-top: 24px; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--border-light); padding-top: 20px;">
                    <a href="{{ route('usuarios.index') }}" class="btn-secondary-action">Cancelar</a>
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-user-shield"></i> Confirmar y Aplicar Rol
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection