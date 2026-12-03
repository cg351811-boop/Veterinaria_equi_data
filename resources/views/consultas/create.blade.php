@extends('layouts.app')

@section('title', 'Registrar Consulta Médica')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 800; color: var(--text-dark);">+ Registrar Consulta Médica</h1>
            <p style="font-size: 13px; color: var(--text-muted);">El médico evalúa al equino, registra constantes, diagnóstico y fija el precio de la atención.</p>
        </div>
        <a href="{{ route('consultas.index') }}" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left"></i> Volver a Consultas
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('consultas.store') }}" method="POST">
                @csrf

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                    <div class="form-group">
                        <label class="form-label">Folio de Consulta *</label>
                        <input type="text" name="folio" class="form-control" value="{{ old('folio', $siguienteFolio) }}" required readonly style="background: #FAF8F6; font-weight: 700; color: var(--primary);">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Paciente Equino *</label>
                        <select name="caballo_id" class="form-control" required>
                            <option value="">-- Seleccionar Caballo --</option>
                            @foreach($caballos as $c)
                                <option value="{{ $c->id }}" {{ old('caballo_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->nombre }} ({{ $c->raza }} • Box {{ $c->box }}) - Dueño: {{ $c->propietario->name ?? 'Rancho' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Médico Veterinario Tratante *</label>
                        <select name="veterinario_id" class="form-control" required>
                            @foreach($veterinarios as $v)
                                <option value="{{ $v->id }}" {{ (old('veterinario_id', Auth::id()) == $v->id) ? 'selected' : '' }}>
                                    {{ $v->name }} ({{ $v->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Fecha y Hora de Atención *</label>
                        <input type="datetime-local" name="fecha" class="form-control" value="{{ old('fecha', date('Y-m-d\TH:i')) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Categoría de Evento *</label>
                        <select name="categoria" class="form-control" required>
                            <option value="Consulta General" {{ old('categoria') === 'Consulta General' ? 'selected' : '' }}>Consulta General</option>
                            <option value="Odontología" {{ old('categoria') === 'Odontología' ? 'selected' : '' }}>Odontología (Limado dental)</option>
                            <option value="Enfermedad" {{ old('categoria') === 'Enfermedad' ? 'selected' : '' }}>Enfermedad / Cojera</option>
                            <option value="Urgencias / Cólico" {{ old('categoria') === 'Urgencias / Cólico' ? 'selected' : '' }}>Urgencias / Cólico</option>
                            <option value="Vacuna" {{ old('categoria') === 'Vacuna' ? 'selected' : '' }}>Vacunación / Biológico</option>
                            <option value="Revisión" {{ old('categoria') === 'Revisión' ? 'selected' : '' }}>Revisión / Gestación</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Estado de la Consulta *</label>
                        <select name="estado" class="form-control" required>
                            <option value="Completada" {{ old('estado') === 'Completada' ? 'selected' : '' }}>Completada</option>
                            <option value="Confirmada" {{ old('estado') === 'Confirmada' ? 'selected' : '' }}>Confirmada</option>
                            <option value="En curso" {{ old('estado') === 'En curso' ? 'selected' : '' }}>En curso</option>
                            <option value="Pendiente" {{ old('estado') === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
                        </select>
                    </div>
                </div>

                <!-- PRECIO DE CONSULTA (REQUISITO: EL MÉDICO DA EL PRECIO) -->
                <div style="background: var(--primary-light); border: 1.5px solid var(--primary); border-radius: 12px; padding: 18px; margin: 10px 0 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <label class="form-label" style="color: var(--primary); font-size: 14px; margin-bottom: 2px;">
                                <i class="fa-solid fa-hand-holding-dollar"></i> Honorario / Precio de la Consulta (MXN) *
                            </label>
                            <div style="font-size: 12px; color: var(--text-muted);">
                                El médico veterinario define el costo según la complejidad y procedimientos aplicados.
                            </div>
                        </div>
                        <div style="width: 200px;">
                            <input type="number" step="0.01" name="costo" class="form-control" value="{{ old('costo', '1500.00') }}" placeholder="0.00" required style="font-size: 18px; font-weight: 800; color: var(--primary); text-align: right;">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Motivo Clínico de Consulta *</label>
                    <input type="text" name="motivo" class="form-control" value="{{ old('motivo') }}" placeholder="Ej. Claudicación en extremidad anterior izquierda tras entrenamiento..." required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                    <div class="form-group">
                        <label class="form-label">Diagnóstico Clínico</label>
                        <textarea name="diagnostico" rows="3" class="form-control" placeholder="Hallazgos palpatorios, auscultación, radiología...">{{ old('diagnostico') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Tratamiento Indicado</label>
                        <textarea name="tratamiento_indicado" rows="3" class="form-control" placeholder="Pauta farmacológica, reposo en box o derivación...">{{ old('tratamiento_indicado') }}</textarea>
                    </div>
                </div>

                <div style="border-top: 1px solid var(--border-light); padding-top: 16px; margin-top: 10px;">
                    <div style="font-weight: 800; font-size: 13.5px; color: var(--text-dark); margin-bottom: 12px;">
                        <i class="fa-solid fa-heart-pulse" style="color: var(--primary);"></i> Constantes Clínicas en Box (Opcionales)
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px;">
                        <div class="form-group">
                            <label class="form-label">Frec. Cardíaca (lpm)</label>
                            <input type="number" name="frec_cardiaca" class="form-control" value="{{ old('frec_cardiaca', 36) }}" placeholder="36">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Frec. Respiratoria (rpm)</label>
                            <input type="number" name="frec_respiratoria" class="form-control" value="{{ old('frec_respiratoria', 12) }}" placeholder="12">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Temperatura (°C)</label>
                            <input type="number" step="0.1" name="temperatura" class="form-control" value="{{ old('temperatura', 37.8) }}" placeholder="37.8">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Peso (kg)</label>
                            <input type="number" step="0.5" name="peso" class="form-control" value="{{ old('peso', 465) }}" placeholder="465">
                        </div>
                    </div>
                </div>

                <div class="form-group" style="width: 250px;">
                    <label class="form-label">Fecha de Próxima Revisión</label>
                    <input type="date" name="proxima_revision" class="form-control" value="{{ old('proxima_revision') }}">
                </div>

                <div style="margin-top: 24px; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--border-light); padding-top: 20px;">
                    <a href="{{ route('consultas.index') }}" class="btn-secondary-action">Cancelar</a>
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-check"></i> Guardar Consulta y Emitir Honorario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection