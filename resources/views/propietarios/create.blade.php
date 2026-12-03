@extends('layouts.app')

@section('title', 'Alta de Propietario / Cliente')

@section('content')
<div style="max-width: 700px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 800; color: var(--text-dark);">+ Registrar Nuevo Propietario</h1>
            <p style="font-size: 13px; color: var(--text-muted);">Crea la cuenta de usuario con rol de propietario para acceso a sus expedientes.</p>
        </div>
        <a href="{{ route('propietarios.index') }}" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left"></i> Volver a Directorio
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('propietarios.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label">Nombre Completo del Propietario *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Ej. Roberto Garza Sada" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div class="form-group">
                        <label class="form-label">Correo Electrónico (Acceso Portal) *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="correo@rancho.com" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Contraseña de Acceso *</label>
                        <input type="password" name="password" class="form-control" value="Cliente123*" required>
                        <small style="color: var(--text-muted); font-size: 11px;">Mínimo 6 caracteres (encriptada con Bcrypt).</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nombre de Rancho / Haras *</label>
                        <input type="text" name="rancho" class="form-control" value="{{ old('rancho') }}" placeholder="Ej. Rancho San Juan, Haras El Trébol" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Teléfono Móvil de Contacto *</label>
                        <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}" placeholder="Ej. +52 442 123 4567" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Ciudad / Estado</label>
                    <input type="text" name="ciudad" class="form-control" value="{{ old('ciudad') }}" placeholder="Ej. Querétaro, Qro.">
                </div>

                <div style="margin-top: 24px; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--border-light); padding-top: 20px;">
                    <a href="{{ route('propietarios.index') }}" class="btn-secondary-action">Cancelar</a>
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-user-check"></i> Registrar Propietario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection