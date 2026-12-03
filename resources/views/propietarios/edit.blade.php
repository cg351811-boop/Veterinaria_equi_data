@extends('layouts.app')

@section('title', 'Modificar Propietario')

@section('content')
<div style="max-width: 700px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 800; color: var(--text-dark);">Modificar Datos de Propietario</h1>
            <p style="font-size: 13px; color: var(--text-muted);">Actualizar información de contacto, rancho o credenciales</p>
        </div>
        <a href="{{ route('propietarios.index') }}" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left"></i> Volver
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('propietarios.update', $propietario->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nombre Completo del Propietario *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $propietario->name) }}" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Correo Electrónico *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $propietario->email) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nueva Contraseña (Dejar en blanco para no cambiar)</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nombre de Rancho / Haras *</label>
                        <input type="text" name="rancho" class="form-control" value="{{ old('rancho', $propietario->rancho) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Teléfono Móvil *</label>
                        <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $propietario->telefono) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Ciudad / Estado</label>
                    <input type="text" name="ciudad" class="form-control" value="{{ old('ciudad', $propietario->ciudad) }}">
                </div>

                <div style="margin-top: 24px; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--border-light); padding-top: 20px;">
                    <a href="{{ route('propietarios.index') }}" class="btn-secondary-action">Cancelar</a>
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection