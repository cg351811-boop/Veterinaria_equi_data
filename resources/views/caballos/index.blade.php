@extends('layouts.app')

@section('title', 'Padrón Clínico Equino • Equidata')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
    <div>
        <div style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px;">
            REGISTRO Y CONTROL VISUAL
        </div>
        <h1 style="font-size: 24px; font-weight: 800; color: var(--text-dark);">Caballos (A–Z)</h1>
        <p style="font-size: 13px; color: var(--text-muted);">
            Padrón ordenado alfabéticamente con fotografías, procedencia, microchip y propietario.
        </p>
    </div>
    @if(Auth::user()->isMedico())
    <div>
        <a href="{{ route('caballos.create') }}" class="btn-primary-action">
            <i class="fa-solid fa-plus"></i> Registrar Caballo
        </a>
    </div>
    @endif
</div>

<!-- FILTROS -->
<div class="card" style="padding: 16px; margin-bottom: 20px;">
    <form action="{{ route('caballos.index') }}" method="GET" style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap;">
        <div style="flex: 2; min-width: 260px;">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre, raza, microchip o propietario..." value="{{ request('buscar') }}">
        </div>

        <div style="flex: 1; min-width: 160px;">
            <select name="estado" class="form-control">
                <option value="todos">Todos los Estados</option>
                <option value="Activo" {{ request('estado') === 'Activo' ? 'selected' : '' }}>Activo</option>
                <option value="En tratamiento" {{ request('estado') === 'En tratamiento' ? 'selected' : '' }}>En tratamiento</option>
                <option value="En revisión" {{ request('estado') === 'En revisión' ? 'selected' : '' }}>En revisión</option>
                <option value="Archivado" {{ request('estado') === 'Archivado' ? 'selected' : '' }}>Archivado</option>
            </select>
        </div>

        <div style="flex: 1; min-width: 160px;">
            <select name="procedencia" class="form-control">
                <option value="todas">Toda Procedencia</option>
                <option value="Nacional" {{ request('procedencia') === 'Nacional' ? 'selected' : '' }}>Nacional</option>
                <option value="Importado" {{ request('procedencia') === 'Importado' ? 'selected' : '' }}>Importado</option>
                <option value="Exportado" {{ request('procedencia') === 'Exportado' ? 'selected' : '' }}>Exportado</option>
            </select>
        </div>

        <button type="submit" class="btn-secondary-action">
            <i class="fa-solid fa-filter"></i> Filtrar
        </button>

        @if(request()->hasAny(['buscar', 'estado', 'procedencia']))
        <a href="{{ route('caballos.index') }}" class="btn-secondary-action" style="color: var(--red);">
            <i class="fa-solid fa-rotate-left"></i> Limpiar
        </a>
        @endif
    </form>
</div>

<!-- TABLA DE CABALLOS -->
<div class="card">
    <div class="card-header">
        <div class="card-title">Padrón Clínico Equino</div>
        <span style="font-size: 12.5px; color: var(--text-muted);">Mostrando {{ $caballos->count() }} pacientes</span>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Foto & Paciente</th>
                    <th>Edad / Sexo</th>
                    <th>Procedencia</th>
                    <th>Propietario / Rancho</th>
                    <th>Consultas</th>
                    <th>Estado</th>
                    <th style="text-align: right;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($caballos as $c)
                <tr>
                    <td>
                        <div class="horse-cell">
                            @if($c->foto_url)
                                <img src="{{ $c->foto_url }}" alt="{{ $c->nombre }}" style="width: 44px; height: 44px; border-radius: 12px; object-fit: cover; border: 1.5px solid var(--border);">
                            @else
                                <div class="horse-thumb">
                                    <i class="fa-solid fa-horse"></i>
                                </div>
                            @endif
                            <div>
                                <a href="{{ route('caballos.show', $c->id) }}" style="font-weight: 800; color: var(--text-dark); text-decoration: none;">
                                    {{ $c->nombre }}
                                </a>
                                <div style="font-size: 11px; color: var(--text-muted);">
                                    {{ $c->raza }} • {{ $c->box ?? 'Box' }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $c->edad_anos }}</div>
                        <div style="font-size: 11.5px; color: var(--text-muted);">{{ $c->sexo }} • {{ $c->capa }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 700;">{{ $c->procedencia }}</div>
                        <div style="font-size: 11px; color: var(--text-muted);">{{ $c->origen_detalle ?? 'México' }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 700;">{{ $c->propietario->name ?? 'Rancho' }}</div>
                        <div style="font-size: 11px; color: var(--text-muted);">{{ $c->propietario->rancho ?? 'Particular' }}</div>
                    </td>
                    <td style="font-weight: 700;">
                        {{ $c->consultas->count() }} {{ $c->consultas->count() == 1 ? 'consulta' : 'consultas' }}
                    </td>
                    <td>
                        <span class="badge {{ $c->estado === 'Activo' ? 'badge-success' : ($c->estado === 'En tratamiento' ? 'badge-blue' : 'badge-warning') }}">
                            {{ $c->estado }}
                        </span>
                    </td>
                    <td style="text-align: right;">
                        <div style="display: inline-flex; gap: 6px;">
                            <a href="{{ route('caballos.show', $c->id) }}" class="btn-secondary-action" style="padding: 6px 10px; font-size: 12px;" title="Ver Expediente">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            @if(Auth::user()->isMedico())
                            <a href="{{ route('caballos.edit', $c->id) }}" class="btn-secondary-action" style="padding: 6px 10px; font-size: 12px;" title="Editar Ficha">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            @endif
                            @if(Auth::user()->isAdmin())
                            <form action="{{ route('caballos.destroy', $c->id) }}" method="POST" onsubmit="return confirm('¿Confirma que desea eliminar definitivamente este caballo del padrón?')" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-secondary-action" style="padding: 6px 10px; font-size: 12px; color: var(--red);" title="Eliminar Caballo">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">
                        No se encontraron caballos registrados con los criterios seleccionados.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection