@extends('layouts.app')

@section('title', 'Mi Perfil • Equidata')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 24px; font-weight: 800; color: var(--text-dark);">Configuración de Mi Perfil</h1>
            <p style="font-size: 13px; color: var(--text-muted);">Personaliza tus datos de contacto, fotografía de usuario y contraseña de acceso.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left"></i> Volver a Inicio
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- SECCIÓN DE FOTO DE PERFIL -->
                <div style="display: flex; align-items: center; gap: 24px; padding-bottom: 24px; margin-bottom: 24px; border-bottom: 1px solid var(--border-light);">
                    <div style="position: relative;">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="Avatar" style="width: 84px; height: 84px; border-radius: 50%; object-fit: cover; border: 3px solid var(--primary);">
                        @else
                            <div style="width: 84px; height: 84px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; border: 2px dashed var(--primary);">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>
                    <div>
                        <label class="form-label">Foto de Perfil / Avatar</label>
                        <input type="file" name="avatar" class="form-control" accept="image/*" style="font-size: 12px; padding: 6px;">
                        <small style="color: var(--text-muted); font-size: 11.5px;">Formatos recomendados: JPG, PNG, WEBP (Máx. 4MB).</small>
                    </div>
                </div>

                <!-- DATOS GENERALES -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                    <div class="form-group">
                        <label class="form-label">Nombre Completo *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Correo Electrónico *</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Rol en el Sistema (Asignado por Administrador)</label>
                        <input type="text" class="form-control" value="{{ strtoupper($user->role) }}" readonly style="background: #F9F7F5; font-weight: 700; color: var(--primary);">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Teléfono de Contacto</label>
                        <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $user->telefono) }}" placeholder="+52 ...">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Rancho / Haras / Institución</label>
                        <input type="text" name="rancho" class="form-control" value="{{ old('rancho', $user->rancho) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Ciudad / Estado</label>
                        <input type="text" name="ciudad" class="form-control" value="{{ old('ciudad', $user->ciudad) }}">
                    </div>
                </div>

                <!-- CAMBIO DE CONTRASEÑA -->
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid var(--border-light);">
                    <div style="font-weight: 800; font-size: 14px; color: var(--text-dark); margin-bottom: 12px;">
                        <i class="fa-solid fa-key" style="color: var(--primary);"></i> Cambiar Contraseña (Opcional)
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px;">
                        <div class="form-group">
                            <label class="form-label">Contraseña Actual</label>
                            <input type="password" name="current_password" class="form-control" placeholder="••••••••">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nueva Contraseña</label>
                            <input type="password" name="new_password" class="form-control" placeholder="••••••••">
                        </div>

                        <div class="form-group">
                            <label class="form-label">Confirmar Nueva Contraseña</label>
                            <input type="password" name="new_password_confirmation" class="form-control" placeholder="••••••••">
                        </div>
                    </div>
                </div>

                <div style="margin-top: 24px; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--border-light); padding-top: 20px;">
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-save"></i> Guardar Cambios en Mi Perfil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection