@extends('layouts.app')

@section('title', 'Expediente Clínico • ' . $caballo->nombre)

@section('content')
<style>
    .patient-header-card {
        background: #FFFFFF;
        border-radius: 18px;
        padding: 24px;
        border: 1px solid var(--border);
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .vitals-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .vital-box {
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }

    .vital-label {
        font-size: 11px;
        font-weight: 800;
        color: var(--text-muted);
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .vital-val {
        font-size: 22px;
        font-weight: 800;
        color: var(--text-dark);
    }

    @media (max-width: 900px) {
        .patient-header-card {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .vitals-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 480px) {
        .vitals-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="patient-header-card">
    <div style="display: flex; gap: 20px; align-items: center;">
        @if($caballo->foto_url)
            <img src="{{ $caballo->foto_url }}" alt="{{ $caballo->nombre }}" style="width: 80px; height: 80px; border-radius: 16px; object-fit: cover; border: 2.5px solid var(--primary);">
        @else
            <div style="width: 80px; height: 80px; border-radius: 16px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 34px;">
                <i class="fa-solid fa-horse"></i>
            </div>
        @endif
        <div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <h1 style="font-size: 26px; font-weight: 800; color: var(--text-dark);">{{ $caballo->nombre }}</h1>
                <span class="badge {{ $caballo->estado === 'Activo' ? 'badge-success' : 'badge-warning' }}">{{ $caballo->estado }}</span>
            </div>
            <div style="font-size: 13.5px; color: var(--text-muted); margin-top: 4px;">
                Propietario: <b style="color: var(--text-dark);">{{ $caballo->propietario->name ?? 'Rancho Celi' }}</b> • {{ $caballo->edad_anos }} • {{ $caballo->sexo }} • {{ $caballo->raza }} ({{ $caballo->capa }})
            </div>
            <div style="font-size: 12px; color: #888; margin-top: 2px;">
                Box: <b>{{ $caballo->box }}</b> ({{ $caballo->pabellon }}) | Microchip: <b>{{ $caballo->microchip ?? 'N/D' }}</b> | Procedencia: <b>{{ $caballo->procedencia }}</b> ({{ $caballo->origen_detalle }})
            </div>
        </div>
    </div>

    <div style="display: flex; gap: 10px;">
        @if(Auth::user()->isMedico())
        <a href="{{ route('caballos.edit', $caballo->id) }}" class="btn-secondary-action">
            <i class="fa-solid fa-pen-to-square"></i> Editar Ficha / Foto
        </a>
        <a href="{{ route('consultas.create') }}" class="btn-primary-action">
            <i class="fa-solid fa-stethoscope"></i> Nueva Consulta
        </a>
        @endif
    </div>
</div>

<!-- ÚLTIMAS CONSTANTES VITALES -->
@php
    $ultimaConsulta = $caballo->consultas->first();
@endphp
<div class="vitals-grid">
    <div class="vital-box">
        <div class="vital-label">Frecuencia Cardíaca</div>
        <div class="vital-val">{{ $ultimaConsulta->frec_cardiaca ?? 36 }} <span style="font-size: 13px; font-weight: 600; color: #888;">lpm</span></div>
    </div>
    <div class="vital-box">
        <div class="vital-label">Frecuencia Respiratoria</div>
        <div class="vital-val">{{ $ultimaConsulta->frec_respiratoria ?? 12 }} <span style="font-size: 13px; font-weight: 600; color: #888;">rpm</span></div>
    </div>
    <div class="vital-box">
        <div class="vital-label">Temperatura Rectal</div>
        <div class="vital-val">{{ $ultimaConsulta->temperatura ?? '37.8' }} <span style="font-size: 13px; font-weight: 600; color: #888;">°C</span></div>
    </div>
    <div class="vital-box">
        <div class="vital-label">Peso Corporal</div>
        <div class="vital-val">{{ $ultimaConsulta->peso ?? '465' }} <span style="font-size: 13px; font-weight: 600; color: #888;">kg</span></div>
    </div>
</div>

<!-- HISTORIAL DE CONSULTAS -->
<div class="card" style="margin-bottom: 24px;">
    <div class="card-header">
        <div>
            <div class="card-title">Historial Clínico y Atenciones Médicas</div>
            <div class="card-subtitle">Evolución diagnóstica, tratamientos y notas de evolución</div>
        </div>
        <span class="badge badge-neutral">{{ $caballo->consultas->count() }} consultas</span>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Folio</th>
                    <th>Fecha</th>
                    <th>Categoría</th>
                    <th>Motivo & Diagnóstico Clínico</th>
                    <th>Veterinario</th>
                    <th>Costo</th>
                    <th>Próx. Revisión</th>
                </tr>
            </thead>
            <tbody>
                @forelse($caballo->consultas as $con)
                <tr>
                    <td style="font-weight: 800; color: var(--primary);">#{{ $con->folio }}</td>
                    <td>{{ $con->fecha->format('d/m/Y H:i') }}</td>
                    <td><span class="badge badge-neutral">{{ $con->categoria }}</span></td>
                    <td>
                        <div style="font-weight: 700; color: var(--text-dark);">{{ $con->motivo }}</div>
                        <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;"><b>Dx:</b> {{ $con->diagnostico ?? 'Sin observaciones' }}</div>
                    </td>
                    <td>{{ $con->veterinario->name ?? 'Dr. Veterinario' }}</td>
                    <td style="font-weight: 800; color: var(--primary);">${{ number_format($con->costo, 2) }}</td>
                    <td>{{ $con->proxima_revision ? $con->proxima_revision->format('d/m/Y') : '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 24px; color: var(--text-muted);">No hay consultas registradas para este ejemplar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ESQUEMA TERAPÉUTICO ACTIVO -->
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Esquemas Terapéuticos y Fármacos</div>
            <div class="card-subtitle">Medicamentos administrados y dosis</div>
        </div>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Fármaco y Dosis</th>
                    <th>Vía y Frecuencia</th>
                    <th>Progreso Dosis</th>
                    <th>Costo</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($caballo->tratamientos as $tr)
                <tr>
                    <td>
                        <div style="font-weight: 700;">{{ $tr->medicamento_nombre }}</div>
                        <div style="font-size: 11.5px; color: var(--text-muted);">{{ $tr->observaciones }}</div>
                    </td>
                    <td>{{ $tr->via }} • {{ $tr->frecuencia }}</td>
                    <td>
                        <div style="font-size: 12px; font-weight: 700; margin-bottom: 4px;">Día {{ $tr->dias_aplicados }} de {{ $tr->dias_totales }} ({{ $tr->porcentaje }}%)</div>
                        <div style="width: 120px; height: 6px; background: #eee; border-radius: 4px; overflow: hidden;">
                            <div style="width: {{ $tr->porcentaje }}%; height: 100%; background: var(--primary);"></div>
                        </div>
                    </td>
                    <td style="font-weight: 800;">${{ number_format($tr->costo_total, 2) }}</td>
                    <td>
                        <span class="badge {{ $tr->estado === 'Crítico' ? 'badge-danger' : 'badge-success' }}">{{ $tr->estado }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 24px; color: var(--text-muted);">No cuenta con tratamientos activos en este momento.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection