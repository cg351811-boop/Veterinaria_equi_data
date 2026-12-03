@extends('layouts.app')

@section('title', 'Reportes Clínicos y Balances')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
    <div>
        <div style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px;">
            REPORTES CLÍNICOS Y COSTOS
        </div>
        <h1 style="font-size: 24px; font-weight: 800; color: var(--text-dark);">Generar Reporte (Excel / PDF)</h1>
        <p style="font-size: 13px; color: var(--text-muted);">
            Lista ordenada por fechas con diagnósticos, tratamientos y atenciones, lista para compartir con el propietario.
        </p>
    </div>
    <div style="display: flex; gap: 10px;">
        <button onclick="window.print()" class="btn-primary-action">
            <i class="fa-solid fa-file-pdf"></i> Exportar / Imprimir PDF
        </button>
    </div>
</div>

<!-- FILTROS DE REPORTE -->
<div class="card" style="padding: 18px; margin-bottom: 24px;">
    <form action="{{ route('reportes.index') }}" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) auto; gap: 14px; align-items: flex-end;">
        <div>
            <label class="form-label">Fecha Inicio</label>
            <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
        </div>

        <div>
            <label class="form-label">Fecha Fin</label>
            <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
        </div>

        <div>
            <label class="form-label">Caballo</label>
            <select name="caballo_id" class="form-control">
                <option value="todos">Todos los caballos</option>
                @foreach($caballos as $cb)
                    <option value="{{ $cb->id }}" {{ request('caballo_id') == $cb->id ? 'selected' : '' }}>{{ $cb->nombre }}</option>
                @endforeach
            </select>
        </div>

        @if(Auth::user()->isMedico())
        <div>
            <label class="form-label">Propietario</label>
            <select name="propietario_id" class="form-control">
                <option value="todos">Todos los propietarios</option>
                @foreach($propietarios as $pr)
                    <option value="{{ $pr->id }}" {{ request('propietario_id') == $pr->id ? 'selected' : '' }}>{{ $pr->name }} ({{ $pr->rancho }})</option>
                @endforeach
            </select>
        </div>
        @endif

        <div>
            <button type="submit" class="btn-primary-action" style="padding: 10px 18px;">
                <i class="fa-solid fa-filter"></i> Aplicar
            </button>
        </div>
    </form>
</div>

<!-- TARJETAS DE TOTALES -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 24px;">
    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 11px; font-weight: 800; color: var(--text-muted); text-transform: uppercase;">ATENCIONES EN EL PERIODO</div>
        <div style="font-size: 28px; font-weight: 800; color: var(--text-dark); margin-top: 4px;">{{ $atencionesCount }}</div>
        <div style="font-size: 11.5px; color: var(--text-muted);">Consultas médicas procesadas</div>
    </div>

    <div class="card" style="padding: 20px; margin: 0;">
        <div style="font-size: 11px; font-weight: 800; color: var(--text-muted); text-transform: uppercase;">CABALLOS ATENDIDOS</div>
        <div style="font-size: 28px; font-weight: 800; color: var(--text-dark); margin-top: 4px;">{{ $caballosAtendidosCount }}</div>
        <div style="font-size: 11.5px; color: var(--text-muted);">Ejemplares únicos en el informe</div>
    </div>

    <div class="card" style="padding: 20px; margin: 0; background: var(--primary-light); border-color: rgba(194,98,43,0.3);">
        <div style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase;">TOTAL DEL REPORTE</div>
        <div style="font-size: 28px; font-weight: 800; color: var(--primary); margin-top: 4px;">${{ number_format($totalMonto, 2) }} MXN</div>
        <div style="font-size: 11.5px; color: var(--text-muted);">Honorarios y procedimientos calculados</div>
    </div>
</div>

<!-- TABLA DEL REPORTE -->
<div class="card">
    <div class="card-header">
        <div class="card-title">Historial Ordenado por Fechas (Diagnósticos, Tratamientos y Costos)</div>
        <span style="font-size: 12px; color: var(--text-muted);">{{ $consultas->count() }} registros</span>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Caballo</th>
                    <th>Propietario</th>
                    <th>Evento</th>
                    <th>Diagnóstico / Motivo</th>
                    <th>Tratamiento / Observación</th>
                    <th>Costo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultas as $con)
                <tr>
                    <td style="font-weight: 700;">{{ $con->fecha->format('d/m/Y') }}</td>
                    <td style="font-weight: 800; color: var(--text-dark);">{{ $con->caballo->nombre }}</td>
                    <td>{{ $con->caballo->propietario->name ?? 'Rancho Celi' }}</td>
                    <td><span class="badge badge-neutral">{{ $con->categoria }}</span></td>
                    <td>
                        <div style="font-weight: 700;">{{ $con->motivo }}</div>
                        <div style="font-size: 11.5px; color: var(--text-muted);">{{ $con->diagnostico }}</div>
                    </td>
                    <td>{{ $con->tratamiento_indicado ?? 'Manejo ambulatorio' }}</td>
                    <td style="font-weight: 800; color: var(--primary);">${{ number_format($con->costo, 2) }} MXN</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 24px; color: var(--text-muted);">No se encontraron atenciones para el rango de fechas seleccionado.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection