@extends('layouts.app')

@section('title', 'Detalle de Consulta • #' . $consulta->folio)

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <div>
            <h1 style="font-size: 22px; font-weight: 800; color: var(--text-dark);">Folio Consulta #{{ $consulta->folio }}</h1>
            <p style="font-size: 13px; color: var(--text-muted);">Fecha: {{ $consulta->fecha->format('d/m/Y H:i') }} | Médico: {{ $consulta->veterinario->name ?? 'Dra. Celina' }}</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('consultas.index') }}" class="btn-secondary-action">
                <i class="fa-solid fa-arrow-left"></i> Volver
            </a>
            <button onclick="window.print()" class="btn-secondary-action">
                <i class="fa-solid fa-print"></i> Imprimir Nota
            </button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-light); padding-bottom: 20px; margin-bottom: 20px;">
                <div>
                    <span style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase;">PACIENTE EQUINO</span>
                    <h2 style="font-size: 20px; font-weight: 800;">{{ $consulta->caballo->nombre }}</h2>
                    <div style="font-size: 13px; color: var(--text-muted);">
                        Propietario: <b>{{ $consulta->caballo->propietario->name ?? 'Rancho' }}</b> ({{ $consulta->caballo->propietario->rancho ?? '' }})
                    </div>
                </div>
                <div style="text-align: right;">
                    <span class="badge {{ $consulta->estado === 'Completada' ? 'badge-success' : 'badge-blue' }}" style="font-size: 13px;">
                        {{ $consulta->estado }}
                    </span>
                    <div style="font-size: 24px; font-weight: 800; color: var(--primary); margin-top: 6px;">
                        ${{ number_format($consulta->costo, 2) }} MXN
                    </div>
                    <div style="font-size: 11px; color: var(--text-muted);">Honorario Clínico Registrado</div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div style="background: #FAF9F7; border-radius: 12px; padding: 16px;">
                    <h4 style="font-size: 13px; font-weight: 800; margin-bottom: 8px; color: var(--text-dark);">Motivo de Consulta</h4>
                    <p style="font-size: 13.5px; color: #444;">{{ $consulta->motivo }}</p>
                </div>

                <div style="background: #FAF9F7; border-radius: 12px; padding: 16px;">
                    <h4 style="font-size: 13px; font-weight: 800; margin-bottom: 8px; color: var(--text-dark);">Diagnóstico Definitivo</h4>
                    <p style="font-size: 13.5px; color: #444;">{{ $consulta->diagnostico ?? 'Sin diagnóstico registrado.' }}</p>
                </div>
            </div>

            <div style="background: #FAF9F7; border-radius: 12px; padding: 16px; margin-bottom: 20px;">
                <h4 style="font-size: 13px; font-weight: 800; margin-bottom: 8px; color: var(--text-dark);">Pauta y Tratamiento Indicado</h4>
                <p style="font-size: 13.5px; color: #444;">{{ $consulta->tratamiento_indicado ?? 'Manejo conservador y reposo en box.' }}</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; text-align: center; border-top: 1px solid var(--border-light); padding-top: 16px;">
                <div>
                    <div style="font-size: 11px; color: var(--text-muted);">Frecuencia Cardíaca</div>
                    <div style="font-size: 16px; font-weight: 800;">{{ $consulta->frec_cardiaca ?? 36 }} lpm</div>
                </div>
                <div>
                    <div style="font-size: 11px; color: var(--text-muted);">Frecuencia Respiratoria</div>
                    <div style="font-size: 16px; font-weight: 800;">{{ $consulta->frec_respiratoria ?? 12 }} rpm</div>
                </div>
                <div>
                    <div style="font-size: 11px; color: var(--text-muted);">Temperatura</div>
                    <div style="font-size: 16px; font-weight: 800;">{{ $consulta->temperatura ?? 37.8 }} °C</div>
                </div>
                <div>
                    <div style="font-size: 11px; color: var(--text-muted);">Peso</div>
                    <div style="font-size: 16px; font-weight: 800;">{{ $consulta->peso ?? 465 }} kg</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection