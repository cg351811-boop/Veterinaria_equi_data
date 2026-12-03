@extends('layouts.app')

@section('title', 'Expedientes Clínicos Equinos • Equidata')

@section('content')
<style>
    .expediente-layout {
        display: grid;
        grid-template-columns: 320px 1fr;
        gap: 24px;
        align-items: flex-start;
    }

    .horse-list-sidebar {
        background: #FFFFFF;
        border-radius: 16px;
        border: 1px solid var(--border);
        overflow: hidden;
    }

    .horse-list-item {
        padding: 14px 18px;
        border-bottom: 1px solid var(--border-light);
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: var(--text-dark);
        transition: background 0.15s;
    }

    .horse-list-item:hover { background: #FAF9F7; }

    .horse-list-item.active {
        background: var(--primary-light);
        border-left: 4px solid var(--primary);
    }

    @media (max-width: 960px) {
        .expediente-layout {
            grid-template-columns: 1fr;
        }
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
    <div>
        <div style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px;">
            HISTORIA CLÍNICA COMPLETA
        </div>
        <h1 style="font-size: 24px; font-weight: 800; color: var(--text-dark);">Expedientes Clínicos</h1>
        <p style="font-size: 13px; color: var(--text-muted);">
            Historial de cambios a lo largo del tiempo, fotografías, constantes médicas y seguimiento diario.
        </p>
    </div>
    @if($caballoSeleccionado)
    <div>
        <button onclick="window.print()" class="btn-primary-action">
            <i class="fa-solid fa-file-pdf"></i> Imprimir Expediente
        </button>
    </div>
    @endif
</div>

<div class="expediente-layout">
    <!-- LISTA DE CABALLOS -->
    <div class="horse-list-sidebar">
        <div style="padding: 16px; border-bottom: 1px solid var(--border-light); background: #FAF8F6;">
            <div style="font-size: 12px; font-weight: 800; color: var(--text-dark); text-transform: uppercase;">Caballos (A–Z)</div>
        </div>
        <div style="max-height: 600px; overflow-y: auto;">
            @forelse($caballos as $c)
            <a href="{{ route('expedientes.index', ['caballo_id' => $c->id]) }}" class="horse-list-item {{ ($caballoSeleccionado && $caballoSeleccionado->id == $c->id) ? 'active' : '' }}">
                @if($c->foto_url)
                    <img src="{{ $c->foto_url }}" alt="{{ $c->nombre }}" style="width: 40px; height: 40px; border-radius: 10px; object-fit: cover;">
                @else
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-horse"></i>
                    </div>
                @endif
                <div style="overflow: hidden;">
                    <div style="font-weight: 800; font-size: 13.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $c->nombre }}</div>
                    <div style="font-size: 11.5px; color: var(--text-muted);">{{ $c->propietario->name ?? 'Propietario' }} • {{ $c->box }}</div>
                </div>
            </a>
            @empty
            <div style="padding: 20px; text-align: center; color: var(--text-muted); font-size: 13px;">No hay caballos para mostrar.</div>
            @endforelse
        </div>
    </div>

    <!-- DETALLE EXPEDIENTE -->
    @if($caballoSeleccionado)
    <div>
        <div class="card" style="padding: 24px; margin-bottom: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px;">
                <div style="display: flex; gap: 18px; align-items: center;">
                    @if($caballoSeleccionado->foto_url)
                        <img src="{{ $caballoSeleccionado->foto_url }}" alt="{{ $caballoSeleccionado->nombre }}" style="width: 72px; height: 72px; border-radius: 16px; object-fit: cover; border: 2.5px solid var(--primary);">
                    @else
                        <div style="width: 72px; height: 72px; border-radius: 16px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 32px;">
                            <i class="fa-solid fa-horse-head"></i>
                        </div>
                    @endif
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <h2 style="font-size: 22px; font-weight: 800; color: var(--text-dark);">{{ $caballoSeleccionado->nombre }}</h2>
                            <span class="badge {{ $caballoSeleccionado->estado === 'Activo' ? 'badge-success' : 'badge-blue' }}">{{ $caballoSeleccionado->estado }}</span>
                        </div>
                        <div style="font-size: 13px; color: var(--text-muted); margin-top: 2px;">
                            Propietario: <b>{{ $caballoSeleccionado->propietario->name ?? 'Rancho Celi' }}</b> • {{ $caballoSeleccionado->edad_anos }} • {{ $caballoSeleccionado->sexo }} • {{ $caballoSeleccionado->raza }}
                        </div>
                        <div style="font-size: 12px; color: #777;">
                            Procedencia: <b>{{ $caballoSeleccionado->procedencia }}</b> ({{ $caballoSeleccionado->origen_detalle }}) | Box: <b>{{ $caballoSeleccionado->box }}</b> | Chip: <b>{{ $caballoSeleccionado->microchip ?? 'N/D' }}</b>
                        </div>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Total Asistencias</div>
                    <div style="font-size: 28px; font-weight: 800; color: var(--primary);">{{ $caballoSeleccionado->consultas->count() }}</div>
                </div>
            </div>

            <!-- CONSTANTES -->
            @php $uc = $caballoSeleccionado->consultas->first(); @endphp
            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; background: #FAF9F7; border-radius: 12px; padding: 16px; text-align: center;">
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: var(--text-muted);">FREC. CARDÍACA</div>
                    <div style="font-size: 18px; font-weight: 800;">{{ $uc->frec_cardiaca ?? 36 }} lpm</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: var(--text-muted);">FREC. RESPIRATORIA</div>
                    <div style="font-size: 18px; font-weight: 800;">{{ $uc->frec_respiratoria ?? 12 }} rpm</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: var(--text-muted);">TEMPERATURA</div>
                    <div style="font-size: 18px; font-weight: 800;">{{ $uc->temperatura ?? 37.8 }} °C</div>
                </div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: var(--text-muted);">PESO ESTIMADO</div>
                    <div style="font-size: 18px; font-weight: 800;">{{ $uc->peso ?? 465 }} kg</div>
                </div>
            </div>
        </div>

        <!-- TIMELINE DE EVENTOS -->
        <div class="card">
            <div class="card-header">
                <div class="card-title">Historial Cronológico de Consultas y Procedimientos</div>
            </div>
            <div class="card-body" style="padding: 0;">
                <table class="data-table" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Evento / Categoría</th>
                            <th>Diagnóstico y Tratamiento</th>
                            <th>Veterinario</th>
                            <th>Arancel</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($caballoSeleccionado->consultas as $con)
                        <tr>
                            <td style="font-weight: 700;">{{ $con->fecha->format('d/m/Y') }}</td>
                            <td><span class="badge badge-neutral">{{ $con->categoria }}</span></td>
                            <td>
                                <div style="font-weight: 700;">{{ $con->motivo }}</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">{{ $con->diagnostico }}</div>
                                @if($con->tratamiento_indicado)
                                <div style="font-size: 11.5px; color: var(--primary); margin-top: 2px;"><b>Tx:</b> {{ $con->tratamiento_indicado }}</div>
                                @endif
                            </td>
                            <td>{{ $con->veterinario->name ?? 'Dra. Celina' }}</td>
                            <td style="font-weight: 800; color: var(--primary);">${{ number_format($con->costo, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 24px; color: var(--text-muted);">Sin consultas registradas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection