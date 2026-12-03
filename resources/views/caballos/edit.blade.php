@extends('layouts.app')

@section('title', 'Editar Ficha • ' . $caballo->nombre)

@section('content')
<div style="max-width: 850px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 800; color: var(--text-dark);">Modificar Ficha de {{ $caballo->nombre }}</h1>
            <p style="font-size: 13px; color: var(--text-muted);">Actualización de reseña clínica, fotografía, box y datos del propietario</p>
        </div>
        <a href="{{ route('caballos.show', $caballo->id) }}" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left"></i> Volver a Ficha
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('caballos.update', $caballo->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- FOTOGRAFÍA ACTUAL Y SUBIDA -->
                <div style="background: #FAF9F7; border: 1px solid var(--border); border-radius: 12px; padding: 18px; margin-bottom: 22px; display: flex; align-items: center; gap: 20px;">
                    <div>
                        @if($caballo->foto_url)
                            <img src="{{ $caballo->foto_url }}" alt="{{ $caballo->nombre }}" style="width: 75px; height: 75px; border-radius: 14px; object-fit: cover; border: 2px solid var(--primary);">
                        @else
                            <div style="width: 75px; height: 75px; border-radius: 14px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 30px;">
                                <i class="fa-solid fa-horse"></i>
                            </div>
                        @endif
                    </div>
                    <div style="flex: 1;">
                        <label class="form-label" style="font-size: 13.5px;">Actualizar Fotografía del Caballo</label>
                        <input type="file" name="foto" class="form-control" accept="image/*" style="font-size: 12px; padding: 6px;">
                        <small style="color: var(--text-muted); font-size: 11.5px;">Selecciona una nueva foto si deseas cambiar la actual (JPG, PNG, WEBP).</small>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                    <div class="form-group">
                        <label class="form-label">Nombre del Equino *</label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $caballo->nombre) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Propietario / Rancho Responsable *</label>
                        <select name="user_id" class="form-control" required>
                            @foreach($propietarios as $p)
                                <option value="{{ $p->id }}" {{ old('user_id', $caballo->user_id) == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} ({{ $p->rancho ?? 'Particular' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Raza o Estirpe *</label>
                        <input type="text" name="raza" class="form-control" value="{{ old('raza', $caballo->raza) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Capa / Coloración *</label>
                        <input type="text" name="capa" class="form-control" value="{{ old('capa', $caballo->capa) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Edad (Años) *</label>
                        <input type="text" name="edad_anos" class="form-control" value="{{ old('edad_anos', $caballo->edad_anos) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sexo *</label>
                        <select name="sexo" class="form-control" required>
                            <option value="Macho" {{ old('sexo', $caballo->sexo) === 'Macho' ? 'selected' : '' }}>Macho</option>
                            <option value="Hembra" {{ old('sexo', $caballo->sexo) === 'Hembra' ? 'selected' : '' }}>Hembra</option>
                            <option value="Castrado" {{ old('sexo', $caballo->sexo) === 'Castrado' ? 'selected' : '' }}>Castrado</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Procedencia *</label>
                        <select name="procedencia" class="form-control" required>
                            <option value="Nacional" {{ old('procedencia', $caballo->procedencia) === 'Nacional' ? 'selected' : '' }}>Nacional</option>
                            <option value="Importado" {{ old('procedencia', $caballo->procedencia) === 'Importado' ? 'selected' : '' }}>Importado</option>
                            <option value="Exportado" {{ old('procedencia', $caballo->procedencia) === 'Exportado' ? 'selected' : '' }}>Exportado</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Origen Detalle / Procedencia</label>
                        <input type="text" name="origen_detalle" class="form-control" value="{{ old('origen_detalle', $caballo->origen_detalle) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Box Asignado *</label>
                        <input type="text" name="box" class="form-control" value="{{ old('box', $caballo->box) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Pabellón / Área</label>
                        <input type="text" name="pabellon" class="form-control" value="{{ old('pabellon', $caballo->pabellon) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Código de Microchip</label>
                        <input type="text" name="microchip" class="form-control" value="{{ old('microchip', $caballo->microchip) }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Estado Clínico *</label>
                        <select name="estado" class="form-control" required>
                            <option value="Activo" {{ old('estado', $caballo->estado) === 'Activo' ? 'selected' : '' }}>Activo</option>
                            <option value="En tratamiento" {{ old('estado', $caballo->estado) === 'En tratamiento' ? 'selected' : '' }}>En tratamiento</option>
                            <option value="En revisión" {{ old('estado', $caballo->estado) === 'En revisión' ? 'selected' : '' }}>En revisión</option>
                            <option value="Archivado" {{ old('estado', $caballo->estado) === 'Archivado' ? 'selected' : '' }}>Archivado</option>
                        </select>
                    </div>
                </div>

                <div style="margin-top: 24px; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--border-light); padding-top: 20px;">
                    <a href="{{ route('caballos.show', $caballo->id) }}" class="btn-secondary-action">Cancelar</a>
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection