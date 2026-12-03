@extends('layouts.app')

@section('title', 'Agregar Medicamento al Stock')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 800; color: var(--text-dark);">+ Agregar Medicamento al Stock</h1>
            <p style="font-size: 13px; color: var(--text-muted);">Registro de nuevo fármaco o biológico en el catálogo clínico de la clínica.</p>
        </div>
        <a href="{{ route('medicamentos.index') }}" class="btn-secondary-action">
            <i class="fa-solid fa-arrow-left"></i> Volver a Medicamentos
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('medicamentos.store') }}" method="POST">
                @csrf

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px;">
                    <div class="form-group">
                        <label class="form-label">Código de Fármaco *</label>
                        <input type="text" name="codigo" class="form-control" value="{{ old('codigo', 'MED-00' . (\App\Models\Medicamento::max('id') + 1)) }}" placeholder="Ej. MED-006" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nombre Comercial *</label>
                        <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" placeholder="Ej. Xilacina 10%, Flunixin Meglumina..." required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Principio Activo</label>
                        <input type="text" name="principio_activo" class="form-control" value="{{ old('principio_activo') }}" placeholder="Ej. Xilacina clorhidrato 100mg/ml">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Presentación *</label>
                        <input type="text" name="presentacion" class="form-control" value="{{ old('presentacion') }}" placeholder="Ej. Frasco ampolla 50 ml, Caja 10 jeringas..." required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Cantidad Inicial en Stock *</label>
                        <input type="number" name="stock_actual" class="form-control" value="{{ old('stock_actual', 10) }}" min="0" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Stock Mínimo de Alerta *</label>
                        <input type="number" name="stock_minimo" class="form-control" value="{{ old('stock_minimo', 4) }}" min="0" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Precio Unitario ($ MXN) *</label>
                        <input type="number" step="0.01" name="precio_unitario" class="form-control" value="{{ old('precio_unitario', '450.00') }}" min="0" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Unidad de Medida *</label>
                        <select name="unidad_medida" class="form-control" required>
                            <option value="ml" {{ old('unidad_medida') === 'ml' ? 'selected' : '' }}>Mililitros (ml)</option>
                            <option value="dosis" {{ old('unidad_medida') === 'dosis' ? 'selected' : '' }}>Dosis</option>
                            <option value="mg" {{ old('unidad_medida') === 'mg' ? 'selected' : '' }}>Miligramos (mg)</option>
                            <option value="piezas" {{ old('unidad_medida') === 'piezas' ? 'selected' : '' }}>Piezas / Frascos</option>
                            <option value="comprimidos" {{ old('unidad_medida') === 'comprimidos' ? 'selected' : '' }}>Comprimidos</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Fecha de Caducidad</label>
                        <input type="date" name="fecha_caducidad" class="form-control" value="{{ old('fecha_caducidad') }}">
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label class="form-label">Indicaciones Terapéuticas y Vía de Administración</label>
                        <textarea name="indicaciones" rows="3" class="form-control" placeholder="Dosis recomendada para cólico, sedación pre-anestésica, etc.">{{ old('indicaciones') }}</textarea>
                    </div>
                </div>

                <div style="margin-top: 24px; display: flex; justify-content: flex-end; gap: 12px; border-top: 1px solid var(--border-light); padding-top: 20px;">
                    <a href="{{ route('medicamentos.index') }}" class="btn-secondary-action">Cancelar</a>
                    <button type="submit" class="btn-primary-action">
                        <i class="fa-solid fa-save"></i> Guardar Medicamento en Stock
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection