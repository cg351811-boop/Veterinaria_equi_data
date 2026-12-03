@extends('layouts.app')

@section('title', 'Directorio de Propietarios y Ranchos')

@section('content')
<style>
    .owner-card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
        gap: 20px;
    }

    .owner-box-card {
        background: #FFFFFF;
        border-radius: 16px;
        border: 1px solid var(--border);
        padding: 20px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .owner-box-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }

    @media (max-width: 480px) {
        .owner-card-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
    <div>
        <div style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px;">
            RELACIÓN DUEÑO – CABALLOS
        </div>
        <h1 style="font-size: 24px; font-weight: 800; color: var(--text-dark);">Propietarios y Ranchos</h1>
        <p style="font-size: 13px; color: var(--text-muted);">
            Registro ágil enfocado en el nombre del propietario y todos los caballos asociados a su nombre.
        </p>
    </div>
    @if(Auth::user()->isMedico())
    <div>
        <a href="{{ route('propietarios.create') }}" class="btn-primary-action">
            <i class="fa-solid fa-user-plus"></i> Registrar Propietario
        </a>
    </div>
    @endif
</div>

<!-- BUSCADOR -->
<div class="card" style="padding: 16px; margin-bottom: 20px;">
    <form action="{{ route('propietarios.index') }}" method="GET" style="display: flex; gap: 14px; align-items: center;">
        <div style="flex: 1;">
            <input type="text" name="buscar" class="form-control" placeholder="Buscar por nombre del propietario o rancho..." value="{{ request('buscar') }}">
        </div>
        <button type="submit" class="btn-secondary-action">
            <i class="fa-solid fa-search"></i> Buscar
        </button>
        @if(request('buscar'))
        <a href="{{ route('propietarios.index') }}" class="btn-secondary-action" style="color: var(--red);">
            <i class="fa-solid fa-rotate-left"></i> Limpiar
        </a>
        @endif
    </form>
</div>

<!-- TARJETAS DE PROPIETARIOS -->
<div class="owner-card-grid">
    @forelse($propietarios as $p)
    <div class="owner-box-card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px; border-bottom: 1px solid var(--border-light); padding-bottom: 12px;">
            <div style="display: flex; gap: 12px; align-items: center;">
                <div style="width: 44px; height: 44px; border-radius: 50%; background: #FAF0E8; color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                    {{ strtoupper(substr($p->name, 0, 2)) }}
                </div>
                <div>
                    <h3 style="font-size: 16px; font-weight: 800; color: var(--text-dark);">{{ $p->name }}</h3>
                    <div style="font-size: 12px; color: var(--text-muted);">{{ $p->rancho ?? 'Particular' }} • {{ $p->ciudad ?? 'México' }}</div>
                </div>
            </div>
            @if(Auth::user()->isMedico())
            <a href="{{ route('propietarios.edit', $p->id) }}" class="btn-secondary-action" style="padding: 4px 10px; font-size: 12px;">
                <i class="fa-solid fa-pen"></i> Modificar
            </a>
            @endif
        </div>

        <div style="font-size: 12px; color: #555; margin-bottom: 12px;">
            <div><i class="fa-regular fa-envelope" style="color: #999; width: 16px;"></i> {{ $p->email }}</div>
            <div style="margin-top: 3px;"><i class="fa-solid fa-phone" style="color: #999; width: 16px;"></i> {{ $p->telefono ?? 'Sin teléfono' }}</div>
        </div>

        <div style="font-size: 11px; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 8px;">
            CABALLOS A SU NOMBRE ({{ $p->caballos->count() }})
        </div>

        <div style="display: flex; flex-direction: column; gap: 6px;">
            @forelse($p->caballos as $cb)
            <div style="background: #FAF9F7; border-radius: 8px; padding: 8px 12px; display: flex; justify-content: space-between; align-items: center; font-size: 12.5px;">
                <a href="{{ route('caballos.show', $cb->id) }}" style="font-weight: 700; color: var(--text-dark); text-decoration: none;">
                    {{ $cb->nombre }} <span style="font-size: 11px; font-weight: 400; color: #777;">• {{ $cb->edad_anos }}, {{ $cb->sexo }}</span>
                </a>
                <span class="badge {{ $cb->estado === 'Activo' ? 'badge-success' : 'badge-blue' }}" style="font-size: 10.5px; padding: 2px 7px;">
                    {{ $cb->estado }}
                </span>
            </div>
            @empty
            <div style="font-size: 12px; color: var(--text-muted); font-style: italic;">Sin caballos activos asociados.</div>
            @endforelse
        </div>
    </div>
    @empty
    <div style="grid-column: 1 / -1; background: #fff; border-radius: 12px; padding: 30px; text-align: center; color: var(--text-muted);">
        No se encontraron propietarios registrados.
    </div>
    @endforelse
</div>
@endsection