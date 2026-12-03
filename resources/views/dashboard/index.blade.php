@extends('layouts.app')

@section('title', 'Inicio • Panel General • Equidata')

@section('content')
<style>
    .welcome-hero {
        background: #FFFFFF;
        border-radius: 18px;
        padding: 28px;
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        background-image: linear-gradient(to right, #FFFFFF 70%, #FFF8F3 100%);
    }

    .hero-pretitle {
        font-size: 11.5px;
        font-weight: 800;
        color: var(--primary);
        letter-spacing: 0.6px;
        text-transform: uppercase;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .hero-title {
        font-size: 26px;
        font-weight: 800;
        color: var(--text-dark);
        margin-bottom: 8px;
    }

    .hero-subtitle {
        font-size: 13.5px;
        color: var(--text-muted);
        max-width: 600px;
        margin-bottom: 20px;
    }

    .hero-actions {
        display: flex;
        gap: 12px;
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .kpi-card {
        background: #FFFFFF;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: transform 0.2s;
    }

    .kpi-card:hover { transform: translateY(-3px); }

    .kpi-title {
        font-size: 12px;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .kpi-value {
        font-size: 26px;
        font-weight: 800;
        color: var(--text-dark);
        line-height: 1;
    }

    .kpi-sub {
        font-size: 11.5px;
        color: var(--text-muted);
        margin-top: 6px;
    }

    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
    }

    @media (max-width: 1100px) {
        .kpi-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .welcome-hero {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
            padding: 20px;
        }

        .hero-title {
            font-size: 21px;
        }

        .hero-actions {
            flex-wrap: wrap;
            width: 100%;
        }
    }

    @media (max-width: 520px) {
        .kpi-grid {
            grid-template-columns: 1fr;
        }
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .data-table th {
        background: #FAF8F6;
        padding: 12px 16px;
        font-size: 11px;
        font-weight: 800;
        color: #7A7A7A;
        text-transform: uppercase;
        border-bottom: 1px solid var(--border);
    }

    .data-table td {
        padding: 14px 16px;
        font-size: 13px;
        border-bottom: 1px solid var(--border-light);
        vertical-align: middle;
    }

    .horse-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .priority-item {
        padding: 14px;
        border-radius: 12px;
        background: #FAF9F7;
        border: 1px solid var(--border-light);
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
</style>

<!-- HERO BIENVENIDA -->
<div class="welcome-hero">
    <div>
        <div class="hero-pretitle">
            <i class="fa-solid fa-wheat-awn"></i> EQUIDATA • SISTEMA CLÍNICO & SOFTWARE EQUINO
        </div>
        <h1 class="hero-title">Buen día, {{ $user->name }}</h1>
        <p class="hero-subtitle">
            Supervisión integral de pacientes hospitalizados, agenda clínica del día, asignación de roles, esquemas farmacológicos y control de stock.
        </p>
        <div class="hero-actions">
            @if(Auth::user()->isMedico())
            <a href="{{ route('consultas.create') }}" class="btn-primary-action">
                <i class="fa-solid fa-plus"></i> Registrar Consulta
            </a>
            <a href="{{ route('caballos.create') }}" class="btn-secondary-action">
                <i class="fa-solid fa-camera"></i> Alta Caballo con Foto
            </a>
            @endif
            @if(Auth::user()->isAdmin())
            <a href="{{ route('usuarios.index') }}" class="btn-secondary-action" style="color: var(--red);">
                <i class="fa-solid fa-users-gear"></i> Asignar Roles
            </a>
            @endif
            <a href="{{ route('profile.show') }}" class="btn-secondary-action">
                <i class="fa-solid fa-user-pen"></i> Mi Perfil
            </a>
        </div>
    </div>
    <div style="display: flex; align-items: center; gap: 16px;">
        <img src="{{ asset('images/logo_equidata.png') }}" style="width: 140px; height: 140px; object-fit: contain; border-radius: 16px; background: #FFF; padding: 6px; border: 1.5px solid var(--border);" alt="Equidata">
    </div>
</div>

<!-- KPI CARDS -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div>
            <div class="kpi-title">Pacientes Equinos</div>
            <div class="kpi-value">{{ $totalCaballos }}</div>
            <div class="kpi-sub">Fichas clínicas con fotografía</div>
        </div>
        <div class="kpi-icon" style="background: var(--primary-light); color: var(--primary);">
            <i class="fa-solid fa-horse"></i>
        </div>
    </div>

    <div class="kpi-card">
        <div>
            <div class="kpi-title">Propietarios / Ranchos</div>
            <div class="kpi-value">{{ $totalPropietarios }}</div>
            <div class="kpi-sub">Haras y criaderos activos</div>
        </div>
        <div class="kpi-icon" style="background: var(--blue-bg); color: var(--blue);">
            <i class="fa-solid fa-users"></i>
        </div>
    </div>

    <div class="kpi-card">
        <div>
            <div class="kpi-title">Consultas Registradas</div>
            <div class="kpi-value">{{ $totalConsultas }}</div>
            <div class="kpi-sub">Historial médico actualizado</div>
        </div>
        <div class="kpi-icon" style="background: var(--green-bg); color: var(--green);">
            <i class="fa-solid fa-stethoscope"></i>
        </div>
    </div>

    <div class="kpi-card">
        <div>
            <div class="kpi-title">Tratamientos Activos</div>
            <div class="kpi-value">{{ $tratamientosActivos }}</div>
            <div class="kpi-sub">Seguimiento diario en Box</div>
        </div>
        <div class="kpi-icon" style="background: var(--amber-bg); color: var(--amber);">
            <i class="fa-solid fa-capsules"></i>
        </div>
    </div>
</div>

<!-- GRID CONTENIDO -->
<div class="dashboard-grid">
    <!-- CONSULTAS RECIENTES -->
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Últimas Atenciones y Consultas Clínicas</div>
                <div class="card-subtitle">Flujo de atención y estado del paciente</div>
            </div>
            <a href="{{ route('consultas.index') }}" style="color: var(--primary); text-decoration: none; font-weight: 700; font-size: 13px;">
                Ver todas <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
            </a>
        </div>
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Paciente Equino</th>
                        <th>Propietario</th>
                        <th>Fecha</th>
                        <th>Motivo Clínico</th>
                        <th>Costo</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($consultasRecientes as $consulta)
                    <tr>
                        <td>
                            <div class="horse-cell">
                                @if($consulta->caballo->foto_url)
                                    <img src="{{ $consulta->caballo->foto_url }}" alt="{{ $consulta->caballo->nombre }}" style="width: 38px; height: 38px; border-radius: 10px; object-fit: cover;">
                                @else
                                    <div style="width: 38px; height: 38px; border-radius: 10px; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                        <i class="fa-solid fa-horse"></i>
                                    </div>
                                @endif
                                <div>
                                    <div style="font-weight: 700; color: var(--text-dark);">{{ $consulta->caballo->nombre }}</div>
                                    <div style="font-size: 11px; color: var(--text-muted);">{{ $consulta->caballo->box ?? 'En Caballeriza' }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $consulta->caballo->propietario->name ?? 'Rancho' }}</td>
                        <td>{{ $consulta->fecha->format('d/m/Y') }}</td>
                        <td>
                            <div style="font-weight: 600;">{{ $consulta->categoria }}</div>
                            <div style="font-size: 11.5px; color: var(--text-muted);">{{ Str::limit($consulta->motivo, 32) }}</div>
                        </td>
                        <td style="font-weight: 800; color: var(--primary);">${{ number_format($consulta->costo, 2) }}</td>
                        <td>
                            <span class="badge {{ $consulta->estado === 'Completada' ? 'badge-success' : ($consulta->estado === 'En curso' ? 'badge-blue' : 'badge-warning') }}">
                                {{ $consulta->estado }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- PRIORIDADES DE ATENCIÓN Y STOCK -->
    <div>
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Prioridades de Atención</div>
                    <div class="card-subtitle">Seguimiento farmacológico</div>
                </div>
                <span class="badge badge-warning">Hoy</span>
            </div>
            <div class="card-body" style="padding-top: 14px;">
                @foreach($prioridades as $p)
                <div class="priority-item">
                    <div>
                        <div style="font-weight: 700; font-size: 13.5px; color: var(--text-dark);">{{ $p->caballo->nombre }} • {{ $p->caballo->box ?? 'Box' }}</div>
                        <div style="font-size: 11.5px; color: var(--text-muted);">{{ $p->medicamento_nombre }}</div>
                    </div>
                    <div>
                        <span class="badge {{ $p->estado === 'Crítico' ? 'badge-danger' : ($p->estado === 'En curso' ? 'badge-blue' : 'badge-success') }}">
                            {{ $p->estado }}
                        </span>
                    </div>
                </div>
                @endforeach
                <a href="{{ route('tratamientos.index') }}" class="btn-secondary-action" style="width: 100%; justify-content: center; margin-top: 8px;">
                    Ir a Gestión de Tratamientos
                </a>
            </div>
        </div>
    </div>
</div>
@endsection