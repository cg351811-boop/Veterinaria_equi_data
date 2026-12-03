@extends('layouts.app')

@section('title', 'Control de Stock y Medicamentos')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
    <div>
        <div style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px;">
            FARMACIA & INVENTARIO CLÍNICO
        </div>
        <h1 style="font-size: 24px; font-weight: 800; color: var(--text-dark);">Stock de Medicamentos</h1>
        <p style="font-size: 13px; color: var(--text-muted);">
            Monitoreo en tiempo real de fármacos, existencias, alertas de caducidad y precios unitarios.
        </p>
    </div>
    @if(Auth::user()->isMedico())
    <div>
        <a href="{{ route('medicamentos.create') }}" class="btn-primary-action">
            <i class="fa-solid fa-plus"></i> Agregar Medicamento al Stock
        </a>
    </div>
    @endif
</div>

<!-- KPI RESUMEN DE STOCK -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 24px;">
    <div class="card" style="padding: 20px; margin: 0; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <div style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Total de Fármacos</div>
            <div style="font-size: 28px; font-weight: 800; color: var(--text-dark);">{{ $totalMedicamentos }}</div>
            <div style="font-size: 11.5px; color: var(--text-muted);">Catálogo oficial activo</div>
        </div>
        <div style="width: 48px; height: 48px; border-radius: 14px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fa-solid fa-boxes-stacked"></i>
        </div>
    </div>

    <div class="card" style="padding: 20px; margin: 0; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <div style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Stock Mínimo / Alerta</div>
            <div style="font-size: 28px; font-weight: 800; color: {{ $stockBajoCount > 0 ? 'var(--red)' : 'var(--green)' }};">{{ $stockBajoCount }}</div>
            <div style="font-size: 11.5px; color: var(--text-muted);">Requieren resurtido</div>
        </div>
        <div style="width: 48px; height: 48px; border-radius: 14px; background: {{ $stockBajoCount > 0 ? 'var(--red-bg)' : 'var(--green-bg)' }}; color: {{ $stockBajoCount > 0 ? 'var(--red)' : 'var(--green)' }}; display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
    </div>

    <div class="card" style="padding: 20px; margin: 0; display: flex; align-items: center; justify-content: space-between;">
        <div>
            <div style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Disponibilidad</div>
            <div style="font-size: 28px; font-weight: 800; color: var(--green);">98.4%</div>
            <div style="font-size: 11.5px; color: var(--text-muted);">Cobertura para quirófano y box</div>
        </div>
        <div style="width: 48px; height: 48px; border-radius: 14px; background: var(--green-bg); color: var(--green); display: flex; align-items: center; justify-content: center; font-size: 20px;">
            <i class="fa-solid fa-check-double"></i>
        </div>
    </div>
</div>

<!-- FILTRO Y BUSCADOR -->
<div class="card" style="padding: 16px; margin-bottom: 20px;">
    <form action="{{ route('medicamentos.index') }}" method="GET" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="flex: 2; min-width: 250px;">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar por código, nombre comercial o principio activo..." value="{{ request('buscar') }}">
        </div>

        <div style="flex: 1; min-width: 160px;">
            <select name="filtro" class="form-control">
                <option value="">Todos los medicamentos</option>
                <option value="stock_bajo" {{ request('filtro') === 'stock_bajo' ? 'selected' : '' }}>Solo con Stock Bajo</option>
            </select>
        </div>

        <button type="submit" class="btn-secondary-action">
            <i class="fa-solid fa-filter"></i> Filtrar
        </button>

        @if(request()->hasAny(['buscar', 'filtro']))
        <a href="{{ route('medicamentos.index') }}" class="btn-secondary-action" style="color: var(--red);">
            <i class="fa-solid fa-rotate-left"></i> Limpiar
        </a>
        @endif
    </form>
</div>

<!-- TABLA DE INVENTARIO -->
<div class="card">
    <div class="card-header">
        <div class="card-title">Inventario de Fármacos y Terapias</div>
        <span style="font-size: 12.5px; color: var(--text-muted);">Mostrando {{ $medicamentos->count() }} ítems</span>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre Comercial & Principio Activo</th>
                    <th>Presentación</th>
                    <th>Existencia Stock</th>
                    <th>Mínimo</th>
                    <th>Precio Unitario</th>
                    <th>Caducidad</th>
                    <th>Estado Stock</th>
                    <th style="text-align: right;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($medicamentos as $m)
                <tr>
                    <td style="font-weight: 800; color: var(--primary);">{{ $m->codigo }}</td>
                    <td>
                        <div style="font-weight: 700; color: var(--text-dark);">{{ $m->nombre }}</div>
                        <div style="font-size: 11.5px; color: var(--text-muted);">{{ $m->principio_activo ?? 'Fórmula especializada' }}</div>
                    </td>
                    <td>{{ $m->presentacion }}</td>
                    <td>
                        <span style="font-size: 16px; font-weight: 800; color: {{ $m->enAlertaStock() ? 'var(--red)' : 'var(--text-dark)' }};">
                            {{ $m->stock_actual }}
                        </span>
                        <span style="font-size: 12px; color: var(--text-muted);">{{ $m->unidad_medida }}</span>
                    </td>
                    <td style="font-size: 12px; color: var(--text-muted);">{{ $m->stock_minimo }} {{ $m->unidad_medida }}</td>
                    <td style="font-weight: 800; color: var(--primary);">${{ number_format($m->precio_unitario, 2) }}</td>
                    <td style="font-size: 12px;">{{ $m->fecha_caducidad ? $m->fecha_caducidad->format('d/m/Y') : '—' }}</td>
                    <td>
                        @if($m->enAlertaStock())
                            <span class="badge badge-danger"><i class="fa-solid fa-triangle-exclamation"></i> Stock Bajo</span>
                        @else
                            <span class="badge badge-success"><i class="fa-solid fa-check"></i> Óptimo</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <div style="display: inline-flex; gap: 6px;">
                            <a href="{{ route('medicamentos.edit', $m->id) }}" class="btn-secondary-action" style="padding: 6px 10px; font-size: 12px;" title="Editar o Modificar Stock">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            @if(Auth::user()->isAdmin())
                            <form action="{{ route('medicamentos.destroy', $m->id) }}" method="POST" onsubmit="return confirm('¿Confirma que desea eliminar este medicamento del stock?')" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-secondary-action" style="padding: 6px 10px; font-size: 12px; color: var(--red);">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 24px; color: var(--text-muted);">No se encontraron medicamentos en el stock.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection