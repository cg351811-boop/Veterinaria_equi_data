@extends('layouts.app')

@section('title', 'Portal Propietario • Mis Caballos • Equidata')

@section('content')
<style>
    .owner-banner {
        background: #FFFFFF;
        border-radius: 18px;
        padding: 28px;
        border: 1px solid var(--border);
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-image: linear-gradient(to right, #FFFFFF 75%, #FDF6F0 100%);
    }

    .horse-card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .horse-owner-card {
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 20px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .horse-owner-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.04);
    }

    @media (max-width: 768px) {
        .owner-banner {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
            padding: 20px;
        }
    }

    @media (max-width: 480px) {
        .horse-card-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="owner-banner">
    <div>
        <div style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px;">
            <i class="fa-solid fa-shield-halved"></i> EQUIDATA • PORTAL PRIVADO DE PROPIETARIOS
        </div>
        <h1 style="font-size: 24px; font-weight: 800; color: var(--text-dark);">Bienvenido(a), {{ $user->name }}</h1>
        <p style="font-size: 13.5px; color: var(--text-muted); margin-top: 4px;">
            Rancho / Criadero: <b>{{ $user->rancho ?? 'Asociado Equidata' }}</b> | Teléfono de contacto: {{ $user->telefono ?? 'No registrado' }}
        </p>
        <div style="margin-top: 14px; display: inline-flex; align-items: center; gap: 8px; font-size: 12.5px; color: var(--green); background: var(--green-bg); padding: 6px 14px; border-radius: 20px; font-weight: 700;">
            <i class="fa-solid fa-lock"></i> Por seguridad y privacidad, usted únicamente tiene acceso a los expedientes de sus propios equinos.
        </div>
    </div>
    <div>
        <div style="text-align: right;">
            <div style="font-size: 12px; color: var(--text-muted);">Caballos a su nombre</div>
            <div style="font-size: 32px; font-weight: 800; color: var(--primary);">{{ $misCaballos->count() }}</div>
        </div>
    </div>
</div>

<h2 style="font-size: 17px; font-weight: 800; color: var(--text-dark); margin-bottom: 16px;">
    <i class="fa-solid fa-horse-head" style="color: var(--primary);"></i> Sus Pacientes Equinos Registrados
</h2>

<div class="horse-card-grid">
    @forelse($misCaballos as $caballo)
    <div class="horse-owner-card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
            <div style="display: flex; gap: 12px; align-items: center;">
                @if($caballo->foto_url)
                    <img src="{{ $caballo->foto_url }}" alt="{{ $caballo->nombre }}" style="width: 50px; height: 50px; border-radius: 12px; object-fit: cover; border: 1.5px solid var(--border);">
                @else
                    <div style="width: 50px; height: 50px; border-radius: 12px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 22px;">
                        <i class="fa-solid fa-horse"></i>
                    </div>
                @endif
                <div>
                    <h3 style="font-size: 17px; font-weight: 800; color: var(--text-dark);">{{ $caballo->nombre }}</h3>
                    <div style="font-size: 12px; color: var(--text-muted);">{{ $caballo->raza }} • {{ $caballo->capa }}</div>
                </div>
            </div>
            <span class="badge {{ $caballo->estado === 'Activo' ? 'badge-success' : 'badge-warning' }}">
                {{ $caballo->estado }}
            </span>
        </div>

        <div style="background: #FAF9F7; border-radius: 10px; padding: 12px; font-size: 12.5px; margin-bottom: 16px; display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
            <div><b>Ubicación:</b> {{ $caballo->box ?? 'Caballeriza' }}</div>
            <div><b>Edad/Sexo:</b> {{ $caballo->edad_anos }} • {{ $caballo->sexo }}</div>
            <div><b>Procedencia:</b> {{ $caballo->procedencia }}</div>
            <div><b>Microchip:</b> {{ $caballo->microchip ?? 'N/D' }}</div>
        </div>

        <div style="display: flex; gap: 10px;">
            <a href="{{ route('caballos.show', $caballo->id) }}" class="btn-primary-action" style="flex: 1; justify-content: center; font-size: 12.5px; padding: 8px 12px;">
                <i class="fa-solid fa-file-medical"></i> Ver Expediente Completo
            </a>
        </div>
    </div>
    @empty
    <div style="grid-column: 1 / -1; background: #fff; border-radius: 12px; padding: 40px; text-align: center; border: 1px dashed var(--border);">
        <i class="fa-solid fa-horse" style="font-size: 36px; color: #CCC; margin-bottom: 12px;"></i>
        <h3>No tiene caballos vinculados actualmente</h3>
        <p style="color: var(--text-muted); font-size: 13.5px; margin-top: 4px;">Comuníquese con el personal médico de Equidata para dar de alta sus ejemplares.</p>
    </div>
    @endforelse
</div>

<!-- CONSULTAS RECIENTES DE SUS CABALLOS -->
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Historial de Consultas de sus Caballos</div>
            <div class="card-subtitle">Atenciones y diagnósticos realizados por el equipo médico de Equidata</div>
        </div>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr>
                    <th>Folio</th>
                    <th>Caballo</th>
                    <th>Fecha</th>
                    <th>Categoría</th>
                    <th>Médico Tratante</th>
                    <th>Costo</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultas as $c)
                <tr>
                    <td style="font-weight: 700; color: var(--primary);">#{{ $c->folio }}</td>
                    <td style="font-weight: 700;">{{ $c->caballo->nombre }}</td>
                    <td>{{ $c->fecha->format('d/m/Y H:i') }}</td>
                    <td><span class="badge badge-neutral">{{ $c->categoria }}</span></td>
                    <td>{{ $c->veterinario->name ?? 'Dra. Celina' }}</td>
                    <td style="font-weight: 800;">${{ number_format($c->costo, 2) }}</td>
                    <td>
                        <a href="{{ route('consultas.show', $c->id) }}" class="btn-secondary-action" style="padding: 4px 10px; font-size: 12px;">
                            <i class="fa-solid fa-eye"></i> Ver Detalle
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 24px; color: var(--text-muted);">No hay consultas registradas para sus caballos.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection