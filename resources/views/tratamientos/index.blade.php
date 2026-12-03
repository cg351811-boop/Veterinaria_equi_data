@extends('layouts.app')

@section('title', 'Gestión de Tratamientos Farmacológicos • Equidata')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
    <div>
        <div style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px;">
            TERAPIA Y MEDICAMENTOS
        </div>
        <h1 style="font-size: 24px; font-weight: 800; color: var(--text-dark);">Tratamientos</h1>
        <p style="font-size: 13px; color: var(--text-muted);">
            Registra medicamentos, modifica dosis en curso y calcula automáticamente el costo total.
        </p>
    </div>
    @if(Auth::user()->isMedico())
    <div>
        <a href="{{ route('tratamientos.create') }}" class="btn-primary-action">
            <i class="fa-solid fa-plus"></i> Registrar Tratamiento
        </a>
    </div>
    @endif
</div>

<!-- TABLA TRATAMIENTOS -->
<div class="card">
    <div class="card-header">
        <div class="card-title">Esquemas Terapéuticos Activos y de Monitoreo</div>
        <span style="font-size: 12.5px; color: var(--text-muted);">{{ $tratamientos->count() }} esquemas</span>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Caballo</th>
                    <th>Medicamento y Dosis</th>
                    <th>Frecuencia / Vía</th>
                    <th>Progreso Dosis</th>
                    <th>Costo Total</th>
                    <th>Estado</th>
                    <th style="text-align: right;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tratamientos as $t)
                <tr>
                    <td>
                        <div class="horse-cell">
                            @if($t->caballo->foto_url)
                                <img src="{{ $t->caballo->foto_url }}" alt="{{ $t->caballo->nombre }}" style="width: 40px; height: 40px; border-radius: 10px; object-fit: cover;">
                            @else
                                <div class="horse-thumb">
                                    <i class="fa-solid fa-horse"></i>
                                </div>
                            @endif
                            <div>
                                <a href="{{ route('caballos.show', $t->caballo->id) }}" style="font-weight: 800; color: var(--text-dark); text-decoration: none;">
                                    {{ $t->caballo->nombre }}
                                </a>
                                <div style="font-size: 11px; color: var(--text-muted);">{{ $t->caballo->box ?? 'Box' }} • {{ $t->caballo->propietario->name ?? 'Rancho' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 700; color: var(--text-dark);">{{ $t->medicamento_nombre }}</div>
                        <div style="font-size: 11.5px; color: var(--text-muted);">{{ $t->observaciones ?? 'Sin notas' }}</div>
                    </td>
                    <td>
                        <div style="font-weight: 600;">{{ $t->frecuencia }}</div>
                        <div style="font-size: 11.5px; color: var(--text-muted);">Vía: {{ $t->via }}</div>
                    </td>
                    <td>
                        <div style="display: flex; align-items: center; justify-content: space-between; font-size: 12px; font-weight: 700; margin-bottom: 4px;">
                            <span>Día {{ $t->dias_aplicados }} de {{ $t->dias_totales }}</span>
                            <span style="color: var(--primary);">{{ $t->porcentaje }}%</span>
                        </div>
                        <div style="width: 140px; height: 7px; background: #eee; border-radius: 4px; overflow: hidden;">
                            <div style="width: {{ $t->porcentaje }}%; height: 100%; background: var(--primary);"></div>
                        </div>
                    </td>
                    <td style="font-weight: 800; color: var(--primary);">${{ number_format($t->costo_total, 2) }}</td>
                    <td>
                        <span class="badge {{ $t->estado === 'Crítico' ? 'badge-danger' : ($t->estado === 'Concluido' ? 'badge-success' : 'badge-blue') }}">
                            {{ $t->estado }}
                        </span>
                    </td>
                    <td style="text-align: right;">
                        @if(Auth::user()->isMedico())
                            @if($t->dias_aplicados < $t->dias_totales)
                            <form action="{{ route('tratamientos.dosis', $t->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn-secondary-action" style="padding: 6px 12px; font-size: 12px; color: var(--green); border-color: rgba(46,125,50,0.3);">
                                    <i class="fa-solid fa-plus"></i> Registrar Dosis
                                </button>
                            </form>
                            @else
                            <span style="font-size: 12px; font-weight: 700; color: var(--green);"><i class="fa-solid fa-check"></i> Completado</span>
                            @endif
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 24px; color: var(--text-muted);">No hay tratamientos registrados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection