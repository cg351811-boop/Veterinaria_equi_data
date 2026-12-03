@extends('layouts.app')

@section('title', 'Alta de Paciente Equino • Equidata')

@section('content')
<div style="max-width: 850px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 800; color: var(--text-dark);">+ Registrar Nuevo Caballo</h1>
            <p style="font-size: 13px; color: var(--text-muted);">Alta en padrón clínico con fotografía, asignación de box y propietario</p>
        </div>
        <a href="{{ route('caballos.index') }}" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left"></i> Volver al Padrón
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('caballos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- FOTOGRAFÍA DEL CABALLO -->
                <div style="background: #FAF9F7; border: 1.5px dashed var(--primary); border-radius: 12px; padding: 18px; margin-bottom: 22px; display: flex; align-items: center; gap: 20px;">
                    <div style="width: 70px; height: 70px; border-radius: 14px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 28px;">
                        <i class="fa-solid fa-camera"></i>
                    </div>
                    <div style="flex: 1;">
                        <label class="form-label" style="font-size: 14px; margin-bottom: 4px;">Fotografía del Caballo</label>
                        <input type="file" name="foto" class="form-control" accept="image/*" style="font-size: 12.5px; padding: 6px;">
                        <small style="color: var(--text-muted); font-size: 11.5px;">Permite identificar visualmente al ejemplar en su ficha y en el padrón clínico (JPG, PNG, WEBP).</small>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                    <div class="form-group">
                        <label class="form-label">Nombre del Equino *</label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" placeholder="Ej. Estrella, Rayo, Trueno..." required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Propietario / Rancho Responsable *</label>
                        <select name="user_id" class="form-control" required>
                            <option value="">-- Seleccionar Propietario --</option>
                            @foreach($propietarios as $p)
                                <option value="{{ $p->id }}" {{ old('user_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} ({{ $p->rancho ?? 'Particular' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Raza o Estirpe *</label>
                        <input type="text" name="raza" class="form-control" value="{{ old('raza') }}" placeholder="Ej. Cuarto de Milla, Frisón, Pura Sangre..." required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Capa / Coloración *</label>
                        <input type="text" name="capa" class="form-control" value="{{ old('capa') }}" placeholder="Ej. Alazán, Tordillo, Colorado..." required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Edad (Años) *</label>
                        <input type="text" name="edad_anos" class="form-control" value="{{ old('edad_anos') }}" placeholder="Ej. 6 años, 4 meses..." required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sexo *</label>
                        <select name="sexo" class="form-control" required>
                            <option value="Macho" {{ old('sexo') === 'Macho' ? 'selected' : '' }}>Macho</option>
                            <option value="Hembra" {{ old('sexo') === 'Hembra' ? 'selected' : '' }}>Hembra</option>
                            <option value="Castrado" {{ old('sexo') === 'Castrado' ? 'selected' : '' }}>Castrado</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Procedencia *</label>
                        <select name="procedencia" class="form-control" required>
                            <option value="Nacional" {{ old('procedencia') === 'Nacional' ? 'selected' : '' }}>Nacional</option>
                            <option value="Importado" {{ old('procedencia') === 'Importado' ? 'selected' : '' }}>Importado</option>
                            <option value="Exportado" {{ old('procedencia') === 'Exportado' ? 'selected' : '' }}>Exportado</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Origen Detalle / Procedencia</label>
                        <input type="text" name="origen_detalle" class="form-control" value="{{ old('origen_detalle') }}" placeholder="Ej. México (Querétaro), España, Texas...">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Box Asignado *</label>
                        <input type="text" name="box" class="form-control" value="{{ old('box') }}" placeholder="Ej. Box 01, Box 02..." required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Pabellón / Área</label>
                        <input type="text" name="pabellon" class="form-control" value="{{ old('pabellon', 'Pabellón A') }}" placeholder="Ej. Pabellón A, Maternidad, Cuidados...">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Código de Microchip</label>
                        <input type="text" name="microchip" class="form-control" value="{{ old('microchip') }}" placeholder="Ej. 9810981099">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Estado Inicial *</label>
                        <select name="estado" class="form-control" required>
                            <option value="Activo" {{ old('estado') === 'Activo' ? 'selected' : '' }}>Activo</option>
                            <option value="En tratamiento" {{ old('estado') === 'En tratamiento' ? 'selected' : '' }}>En tratamiento</option>
                            <option value="En revisión" {{ old('estado') === 'En revisión' ? 'selected' : '' }}>En revisión</option>
                        </select>
                    </div>
                </div>

                <div style="margin-top: 24px; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--border-light); padding-top: 20px;">
                    <a href="{{ route('caballos.index') }}" class="btn-secondary-action">Cancelar</a>
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-save"></i> Guardar y Dar de Alta en Equidata
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection