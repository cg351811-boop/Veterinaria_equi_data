@extends('layouts.app')

@section('title', 'Prescribir Tratamiento Farmacológico')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 800; color: var(--text-dark);">+ Prescribir Tratamiento</h1>
            <p style="font-size: 13px; color: var(--text-muted);">Configuración de dosis, frecuencia, días de terapia y cálculo de costo total.</p>
        </div>
        <a href="{{ route('tratamientos.index') }}" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left"></i> Volver a Tratamientos
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('tratamientos.store') }}" method="POST">
                @csrf

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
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
                        <label class="form-label">Seleccionar Medicamento de Stock (Opcional)</label>
                        <select name="medicamento_id" id="medSelect" class="form-control" onchange="autoFillMed()">
                            <option value="" data-nombre="" data-precio="0">-- Entrada Libre o Elegir Stock --</option>
                            @foreach($medicamentos as $m)
                                <option value="{{ $m->id }}" data-nombre="{{ $m->nombre }} ({{ $m->presentacion }})" data-precio="{{ $m->precio_unitario }}">
                                    {{ $m->nombre }} (Stock: {{ $m->stock_actual }} {{ $m->unidad_medida }} | ${{ number_format($m->precio_unitario, 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label">Nombre del Medicamento / Fórmula *</label>
                        <input type="text" name="medicamento_nombre" id="medNombre" class="form-control" value="{{ old('medicamento_nombre') }}" placeholder="Ej. Fenilbutazona 20% (10 ml), Progesterona en aceite..." required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Dosis Prescrita *</label>
                        <input type="text" name="dosis" class="form-control" value="{{ old('dosis', '10 ml') }}" placeholder="Ej. 10 ml, 1 jeringa, 2 comprimidos..." required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Vía de Administración *</label>
                        <select name="via" class="form-control" required>
                            <option value="Intravenosa (IV)" {{ old('via') === 'Intravenosa (IV)' ? 'selected' : '' }}>Intravenosa (IV lenta)</option>
                            <option value="Intramuscular (IM)" {{ old('via') === 'Intramuscular (IM)' ? 'selected' : '' }}>Intramuscular (IM profunda)</option>
                            <option value="Oral (PO)" {{ old('via') === 'Oral (PO)' ? 'selected' : '' }}>Oral (PO / Pasta)</option>
                            <option value="Subcutánea (SC)" {{ old('via') === 'Subcutánea (SC)' ? 'selected' : '' }}>Subcutánea (SC)</option>
                            <option value="Tópica" {{ old('via') === 'Tópica' ? 'selected' : '' }}>Tópica / Curación</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Frecuencia *</label>
                        <select name="frecuencia" class="form-control" required>
                            <option value="Cada 12 horas">Cada 12 horas</option>
                            <option value="Cada 24 horas" selected>Cada 24 horas</option>
                            <option value="Cada 8 horas">Cada 8 horas</option>
                            <option value="Cada 7 días">Cada 7 días (Semanal)</option>
                            <option value="Dosis única">Dosis única</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Días Totales de Tratamiento *</label>
                        <input type="number" name="dias_totales" id="diasTotales" class="form-control" value="{{ old('dias_totales', 5) }}" min="1" required oninput="calcTotal()">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Días Ya Aplicados *</label>
                        <input type="number" name="dias_aplicados" class="form-control" value="{{ old('dias_aplicados', 1) }}" min="0" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Estado de Monitoreo *</label>
                        <select name="estado" class="form-control" required>
                            <option value="Activo">Activo</option>
                            <option value="Crítico">Crítico (Monitoreo Estricto)</option>
                            <option value="En curso">En curso</option>
                            <option value="Concluido">Concluido</option>
                        </select>
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label">Costo Total del Tratamiento ($ MXN) *</label>
                        <input type="number" step="0.01" name="costo_total" id="costoTotal" class="form-control" value="{{ old('costo_total', '1600.00') }}" required style="font-weight: 800; font-size: 16px; color: var(--primary);">
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label">Observaciones y Cuidados Especiales en Box</label>
                        <textarea name="observaciones" rows="3" class="form-control" placeholder="Ej. Vigilar signos de cólico, administrar con alimento...">{{ old('observaciones') }}</textarea>
                    </div>
                </div>

                <div style="margin-top: 24px; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--border-light); padding-top: 20px;">
                    <a href="{{ route('tratamientos.index') }}" class="btn-secondary-action">Cancelar</a>
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-syringe"></i> Guardar Prescripción
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function autoFillMed() {
        var sel = document.getElementById('medSelect');
        var opt = sel.options[sel.selectedIndex];
        var nombre = opt.getAttribute('data-nombre');
        var precio = parseFloat(opt.getAttribute('data-precio') || 0);

        if (nombre) {
            document.getElementById('medNombre').value = nombre;
            var dias = parseInt(document.getElementById('diasTotales').value || 1);
            document.getElementById('costoTotal').value = (precio * dias).toFixed(2);
        }
    }

    function calcTotal() {
        var sel = document.getElementById('medSelect');
        var opt = sel.options[sel.selectedIndex];
        var precio = parseFloat(opt.getAttribute('data-precio') || 0);
        if (precio > 0) {
            var dias = parseInt(document.getElementById('diasTotales').value || 1);
            document.getElementById('costoTotal').value = (precio * dias).toFixed(2);
        }
    }
</script>
@endsection