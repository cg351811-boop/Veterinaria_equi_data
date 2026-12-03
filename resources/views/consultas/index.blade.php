@extends('layouts.app')

@section('title', 'Consultas Clínicas y Atenciones • Equidata')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
    <div>
        <div style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px;">
            ATENCIÓN VETERINARIA
        </div>
        <h1 style="font-size: 24px; font-weight: 800; color: var(--text-dark);">Consultas Médicas</h1>
        <p style="font-size: 13px; color: var(--text-muted);">
            Historial clínico, diagnósticos, constantes vitales y fijación de costos por atención.
        </p>
    </div>
    @if(Auth::user()->isMedico())
    <div>
        <a href="{{ route('consultas.create') }}" class="btn-primary-action">
            <i class="fa-solid fa-plus"></i> Registrar Consulta
        </a>
    </div>
    @endif
</div>

<!-- FILTROS -->
<div class="card" style="padding: 16px; margin-bottom: 20px;">
    <form action="{{ route('consultas.index') }}" method="GET" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="flex: 1.5; min-width: 220px;">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar por folio, caballo o diagnóstico..." value="{{ request('buscar') }}">
        </div>

        <div style="flex: 1; min-width: 140px;">
            <select name="categoria" class="form-control">
                <option value="todas">Todas las categorías</option>
                <option value="Odontología" {{ request('categoria') === 'Odontología' ? 'selected' : '' }}>Odontología</option>
                <option value="Enfermedad" {{ request('categoria') === 'Enfermedad' ? 'selected' : '' }}>Enfermedad</option>
                <option value="Urgencias / Cólico" {{ request('categoria') === 'Urgencias / Cólico' ? 'selected' : '' }}>Urgencias / Cólico</option>
                <option value="Vacuna" {{ request('categoria') === 'Vacuna' ? 'selected' : '' }}>Vacuna</option>
                <option value="Revisión" {{ request('categoria') === 'Revisión' ? 'selected' : '' }}>Revisión</option>
                <option value="Consulta General" {{ request('categoria') === 'Consulta General' ? 'selected' : '' }}>Consulta General</option>
            </select>
        </div>

        <div style="flex: 1; min-width: 130px;">
            <select name="estado" class="form-control">
                <option value="todos">Todos los estados</option>
                <option value="Completada" {{ request('estado') === 'Completada' ? 'selected' : '' }}>Completada</option>
                <option value="Confirmada" {{ request('estado') === 'Confirmada' ? 'selected' : '' }}>Confirmada</option>
                <option value="En curso" {{ request('estado') === 'En curso' ? 'selected' : '' }}>En curso</option>
                <option value="Pendiente" {{ request('estado') === 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
            </select>
        </div>

        <button type="submit" class="btn-secondary-action">
            <i class="fa-solid fa-filter"></i> Filtrar
        </button>

        @if(request()->hasAny(['buscar', 'categoria', 'estado']))
        <a href="{{ route('consultas.index') }}" class="btn-secondary-action" style="color: var(--red);">
            <i class="fa-solid fa-rotate-left"></i> Limpiar
        </a>
        @endif
    </form>
</div>

<!-- TABLA DE CONSULTAS -->
<div class="card">
    <div class="card-header">
        <div class="card-title">Registro Cronológico de Atenciones</div>
        <span style="font-size: 12.5px; color: var(--text-muted);">{{ $consultas->count() }} consultas</span>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Folio / Fecha</th>
                    <th>Caballo</th>
                    <th>Categoría</th>
                    <th>Motivo y Diagnóstico</th>
                    <th>Veterinario</th>
                    <th>Próx. Revisión</th>
                    <th>Estado</th>
                    <th>Costo</th>
                    <th style="text-align: right;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultas as $c)
                <tr>
                    <td>
                        <div style="font-weight: 800; color: var(--primary);">#{{ $c->folio }}</div>
                        <div style="font-size: 11px; color: var(--text-muted);">{{ $c->fecha->format('d/m/Y H:i') }}</div>
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            @if($c->caballo->foto_url)
                                <img src="{{ $c->caballo->foto_url }}" alt="{{ $c->caballo->nombre }}" style="width: 36px; height: 36px; border-radius: 8px; object-fit: cover;">
                            @else
                                <div style="width: 36px; height: 36px; border-radius: 8px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                    <i class="fa-solid fa-horse"></i>
                                </div>
                            @endif
                            <div>
                                <a href="{{ route('caballos.show', $c->caballo->id) }}" style="font-weight: 700; color: var(--text-dark); text-decoration: none;">
                                    {{ $c->caballo->nombre }}
                                </a>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $c->caballo->propietario->name ?? 'Rancho' }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge badge-neutral">{{ $c->categoria }}</span></td>
                    <td>
                        <div style="font-weight: 700;">{{ $c->motivo }}</div>
                        <div style="font-size: 11.5px; color: var(--text-muted);">{{ Str::limit($c->diagnostico, 35) }}</div>
                    </td>
                    <td style="font-size: 12.5px;">{{ $c->veterinario->name ?? 'Dra. Celina' }}</td>
                    <td style="font-size: 12px;">{{ $c->proxima_revision ? $c->proxima_revision->format('d/m/Y') : '—' }}</td>
                    <td>
                        <span class="badge {{ $c->estado === 'Completada' ? 'badge-success' : ($c->estado === 'En curso' ? 'badge-blue' : 'badge-warning') }}">
                            {{ $c->estado }}
                        </span>
                    </td>
                    <td style="font-weight: 800; color: var(--primary);">${{ number_format($c->costo, 2) }}</td>
                    <td style="text-align: right;">
                        <div style="display: inline-flex; gap: 6px;">
                            <a href="{{ route('consultas.show', $c->id) }}" class="btn-secondary-action" style="padding: 6px 10px; font-size: 12px;" title="Ver Detalle">
                                <i class="fa-solid fa-file-invoice"></i>
                            </a>
                            @if(Auth::user()->isMedico())
                            <a href="{{ route('consultas.edit', $c->id) }}" class="btn-secondary-action" style="padding: 6px 10px; font-size: 12px;" title="Editar">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            @endif
                            @if(Auth::user()->isAdmin())
                            <form action="{{ route('consultas.destroy', $c->id) }}" method="POST" onsubmit="return confirm('¿Desea eliminar este registro de consulta?')" style="display: inline;">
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
                    <td colspan="9" style="text-align: center; padding: 24px; color: var(--text-muted);">No se encontraron consultas registradas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection