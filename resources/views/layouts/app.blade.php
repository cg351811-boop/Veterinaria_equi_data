<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Equidata') • Sistema Clínico Equino</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --primary: #C2622B;
            --primary-hover: #A54F1E;
            --primary-light: #FDF6F0;
            --primary-badge: #FBEADB;
            --bg-main: #F7F5F2;
            --card-bg: #FFFFFF;
            --text-dark: #202428;
            --text-muted: #6C757D;
            --border: #EDE8E3;
            --border-light: #F3EFEA;
            --sidebar-w: 260px;
            --green: #2E7D32;
            --green-bg: #E8F5E9;
            --red: #C62828;
            --red-bg: #FFEBEE;
            --blue: #1565C0;
            --blue-bg: #E3F2FD;
            --amber: #E65100;
            --amber-bg: #FFF3E0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background: var(--bg-main); color: var(--text-dark); min-height: 100vh; display: flex; }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-w);
            background: #FFFFFF;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 20px 16px;
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-light);
            margin-bottom: 16px;
        }

        .brand-logo-img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 12px;
            background: #FFF;
            border: 1px solid var(--border-light);
            padding: 2px;
        }

        .brand-title {
            font-size: 20px;
            font-weight: 800;
            color: #4A2B15;
            line-height: 1.1;
        }

        .brand-title span {
            color: var(--primary);
        }

        .brand-subtitle {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .role-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 14px;
            background: var(--primary-light);
            color: var(--primary);
            border: 1px solid rgba(194, 98, 43, 0.2);
        }

        .nav-section-title {
            font-size: 11px;
            font-weight: 800;
            color: #9E9E9E;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin: 14px 12px 6px;
        }

        .nav-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-item a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 9px 14px;
            border-radius: 10px;
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 600;
            font-size: 13.5px;
            transition: all 0.2s ease;
        }

        .nav-item a:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .nav-item.active a {
            background: var(--primary);
            color: #FFFFFF;
        }

        .nav-link-content {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-badge {
            background: rgba(0,0,0,0.06);
            font-size: 11px;
            padding: 2px 7px;
            border-radius: 12px;
            font-weight: 700;
        }

        .nav-item.active .nav-badge {
            background: rgba(255,255,255,0.25);
            color: #FFFFFF;
        }

        /* USER FOOTER IN SIDEBAR */
        .sidebar-footer {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid var(--border-light);
        }

        .user-profile-widget {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 10px;
            background: #FAFAFA;
            border: 1px solid var(--border-light);
            margin-bottom: 8px;
            text-decoration: none;
            transition: background 0.15s;
        }

        .user-profile-widget:hover {
            background: var(--primary-light);
            border-color: var(--primary);
        }

        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            object-fit: cover;
        }

        .user-info-text {
            line-height: 1.2;
            overflow: hidden;
            flex: 1;
        }

        .user-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-dark);
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
        }

        .user-role-label {
            font-size: 11px;
            color: var(--text-muted);
        }

        .btn-logout {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: transparent;
            border: 1px solid var(--border);
            color: #757575;
            padding: 7px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: var(--red-bg);
            border-color: var(--red);
            color: var(--red);
        }

        /* MAIN CONTENT */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* TOPBAR */
        .topbar {
            height: 70px;
            background: #FFFFFF;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .search-box {
            position: relative;
            width: 440px;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9E9E9E;
            font-size: 14px;
        }

        .search-box input {
            width: 100%;
            background: #F9F7F5;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 10px 14px 10px 38px;
            font-size: 13px;
            color: var(--text-dark);
            outline: none;
            transition: border-color 0.2s;
        }

        .search-box input:focus {
            border-color: var(--primary);
            background: #FFFFFF;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .hospital-status {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            color: var(--green);
            background: var(--green-bg);
            padding: 6px 12px;
            border-radius: 20px;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 0 0 rgba(46, 125, 50, 0.7);
            animation: pulse 1.6s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(46, 125, 50, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(46, 125, 50, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(46, 125, 50, 0); }
        }

        .btn-primary-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary);
            color: #FFFFFF;
            border: none;
            padding: 9px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 2px 6px rgba(194, 98, 43, 0.2);
        }

        .btn-primary-action:hover {
            background: var(--primary-hover);
        }

        .btn-secondary-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #FFFFFF;
            color: var(--text-dark);
            border: 1px solid var(--border);
            padding: 8px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-secondary-action:hover {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary);
        }

        /* DROPDOWN MENU */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-toggle {
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 115%;
            background: #FFFFFF;
            min-width: 220px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 8px 0;
            z-index: 1000;
        }

        .dropdown-menu.show { display: block; }

        .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 18px;
            color: var(--text-dark);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.15s;
        }

        .dropdown-item:hover {
            background: var(--primary-light);
            color: var(--primary);
        }

        .dropdown-divider {
            height: 1px;
            background: var(--border-light);
            margin: 6px 0;
        }

        /* PAGE CONTENT */
        .content-container {
            padding: 28px 32px 60px;
            flex: 1;
        }

        /* FLASH ALERTS */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 14px;
            font-weight: 600;
        }

        .alert-success { background: var(--green-bg); color: var(--green); border: 1px solid rgba(46, 125, 50, 0.2); }
        .alert-danger { background: var(--red-bg); color: var(--red); border: 1px solid rgba(198, 40, 40, 0.2); }

        /* CARDS AND TABLES */
        .card {
            background: #FFFFFF;
            border-radius: 16px;
            border: 1px solid var(--border);
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .card-header {
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-light);
        }

        .card-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-dark);
        }

        .card-subtitle {
            font-size: 12.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .card-body {
            padding: 24px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .badge-success { background: var(--green-bg); color: var(--green); }
        .badge-danger { background: var(--red-bg); color: var(--red); }
        .badge-warning { background: var(--amber-bg); color: var(--amber); }
        .badge-blue { background: var(--blue-bg); color: var(--blue); }
        .badge-neutral { background: #EEEEEE; color: #616161; }

        /* FORM STYLES */
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 13px; font-weight: 700; color: var(--text-dark); margin-bottom: 6px; }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 13.5px;
            outline: none;
            background: #FFFFFF;
            color: var(--text-dark);
            transition: border-color 0.2s;
        }
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(194, 98, 43, 0.1);
        }

        /* BOTÓN HAMBURGUESA Y BACKDROP MÓVIL */
        .mobile-menu-btn {
            display: none;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #FFFFFF;
            color: var(--text-dark);
            font-size: 17px;
            cursor: pointer;
            flex-shrink: 0;
        }

        .sidebar-close-btn {
            display: none;
            margin-left: auto;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: #FAFAFA;
            color: var(--text-dark);
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 15px;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 95;
        }

        .sidebar-backdrop.show {
            display: block;
        }

        /* RESPONSIVE TABLET Y MÓVIL */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.25s ease;
                box-shadow: 0 12px 32px rgba(0, 0, 0, 0.18);
                overflow-y: auto;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
                width: 100%;
            }

            .mobile-menu-btn,
            .sidebar-close-btn {
                display: inline-flex;
            }

            .topbar {
                padding: 12px 18px;
                height: auto;
                min-height: 64px;
                gap: 10px;
                flex-wrap: wrap;
            }

            .search-box {
                flex: 1;
                width: auto;
                min-width: 180px;
            }

            .hospital-status {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .content-container {
                padding: 16px 14px 40px;
            }

            .search-box {
                order: 3;
                flex: 1 1 100%;
                max-width: 100%;
            }

            .topbar-actions {
                margin-left: auto;
                gap: 8px;
            }

            .btn-primary-action,
            .btn-secondary-action {
                padding: 8px 12px;
                font-size: 12.5px;
            }

            .card {
                overflow-x: auto;
            }

            .card-header {
                flex-wrap: wrap;
                gap: 12px;
                padding: 16px;
            }

            .card-body {
                padding: 16px;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .data-table {
                min-width: 620px;
            }

            .content-container [style*="display: flex"][style*="justify-content: space-between"] {
                flex-wrap: wrap;
                gap: 12px;
            }

            .content-container [style*="grid-template-columns"] {
                grid-template-columns: 1fr !important;
            }

            .content-container [style*="max-width:"] {
                max-width: 100% !important;
            }

            .dropdown-menu {
                right: 0;
                max-width: calc(100vw - 24px);
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar(false)"></div>

    <!-- SIDEBAR EQUIDATA -->
    <aside class="sidebar" id="appSidebar">
        <div class="brand-box">
            <img src="{{ asset('images/logo_equidata.png') }}" class="brand-logo-img" alt="Equidata Logo">
            <div>
                <div class="brand-title">Equi<span>data</span></div>
                <div class="brand-subtitle">Clínica & Software Equino</div>
            </div>
            <button type="button" class="sidebar-close-btn" onclick="toggleSidebar(false)" aria-label="Cerrar menú">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="role-badge-pill">
            <i class="fa-solid fa-shield-halved"></i>
            @if(Auth::user()->isAdmin())
                Rol: Administrador Total
            @elseif(Auth::user()->isMedico())
                Rol: Médico Veterinario
            @else
                Rol: Propietario Equino
            @endif
        </div>

        <div class="nav-section-title">Navegación</div>
        <ul class="nav-menu">
            <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}">
                    <span class="nav-link-content"><i class="fa-solid fa-house"></i> Inicio</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('caballos.*') ? 'active' : '' }}">
                <a href="{{ route('caballos.index') }}">
                    <span class="nav-link-content"><i class="fa-solid fa-horse"></i> Caballos (A-Z)</span>
                    <span class="nav-badge">
                        @if(Auth::user()->role === 'propietario')
                            {{ Auth::user()->caballos->count() }}
                        @else
                            {{ \App\Models\Caballo::count() }}
                        @endif
                    </span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('expedientes.*') ? 'active' : '' }}">
                <a href="{{ route('expedientes.index') }}">
                    <span class="nav-link-content"><i class="fa-solid fa-folder-open"></i> Expedientes</span>
                </a>
            </li>

            @if(Auth::user()->isMedico())
            <li class="nav-item {{ request()->routeIs('propietarios.*') ? 'active' : '' }}">
                <a href="{{ route('propietarios.index') }}">
                    <span class="nav-link-content"><i class="fa-solid fa-users"></i> Propietarios</span>
                    <span class="nav-badge">{{ \App\Models\User::where('role', 'propietario')->count() }}</span>
                </a>
            </li>
            @endif
        </ul>

        <div class="nav-section-title">Atención Veterinaria</div>
        <ul class="nav-menu">
            <li class="nav-item {{ request()->routeIs('consultas.*') ? 'active' : '' }}">
                <a href="{{ route('consultas.index') }}">
                    <span class="nav-link-content"><i class="fa-solid fa-stethoscope"></i> Consultas</span>
                    <span class="nav-badge">
                        @if(Auth::user()->role === 'propietario')
                            {{ \App\Models\Consulta::whereIn('caballo_id', Auth::user()->caballos->pluck('id'))->count() }}
                        @else
                            {{ \App\Models\Consulta::count() }}
                        @endif
                    </span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('tratamientos.*') ? 'active' : '' }}">
                <a href="{{ route('tratamientos.index') }}">
                    <span class="nav-link-content"><i class="fa-solid fa-capsules"></i> Tratamientos</span>
                </a>
            </li>

            @if(Auth::user()->isMedico())
            <li class="nav-item {{ request()->routeIs('medicamentos.*') ? 'active' : '' }}">
                <a href="{{ route('medicamentos.index') }}">
                    <span class="nav-link-content"><i class="fa-solid fa-box-open"></i> Stock Medicamentos</span>
                    <span class="nav-badge">{{ \App\Models\Medicamento::count() }}</span>
                </a>
            </li>
            @endif

            <li class="nav-item {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                <a href="{{ route('reportes.index') }}">
                    <span class="nav-link-content"><i class="fa-solid fa-chart-column"></i> Reportes / Costos</span>
                </a>
            </li>
        </ul>

        <!-- APARTADO ADMINISTRADOR: GESTIÓN DE ROLES -->
        @if(Auth::user()->isAdmin())
        <div class="nav-section-title">Administración</div>
        <ul class="nav-menu">
            <li class="nav-item {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                <a href="{{ route('usuarios.index') }}">
                    <span class="nav-link-content"><i class="fa-solid fa-users-gear"></i> Asignar Roles</span>
                    <span class="nav-badge" style="background: var(--red-bg); color: var(--red);">Admin</span>
                </a>
            </li>
        </ul>
        @endif

        <div class="sidebar-footer">
            <a href="{{ route('profile.show') }}" class="user-profile-widget" title="Configurar Mi Perfil">
                @if(Auth::user()->avatar_url)
                    <img src="{{ Auth::user()->avatar_url }}" alt="Avatar" class="avatar-circle">
                @else
                    <div class="avatar-circle">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                @endif
                <div class="user-info-text">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role-label">
                        <i class="fa-solid fa-user-pen" style="font-size: 10px;"></i> Mi Perfil
                    </div>
                </div>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Cerrar Sesión Segura
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN BODY -->
    <div class="main-wrapper">
        <!-- TOPBAR -->
        <header class="topbar">
            <button type="button" class="mobile-menu-btn" onclick="toggleSidebar()" aria-label="Abrir menú">
                <i class="fa-solid fa-bars"></i>
            </button>

            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <form action="{{ route('caballos.index') }}" method="GET">
                    <input type="text" name="buscar" placeholder="Buscar por caballo, microchip o propietario en Equidata..." value="{{ request('buscar') }}">
                </form>
            </div>

            <div class="topbar-actions">
                <div class="hospital-status">
                    <div class="pulse-dot"></div>
                    <span>Hospital Activo • Guardia 24h</span>
                </div>

                @if(Auth::user()->isMedico())
                <a href="{{ route('consultas.create') }}" class="btn-primary-action">
                    <i class="fa-solid fa-plus"></i> Registrar Consulta
                </a>
                @endif

                <!-- DROPDOWN DE ACCIONES RÁPIDAS -->
                <div class="dropdown">
                    <button class="btn-secondary-action dropdown-toggle" onclick="toggleDropdown()">
                        <i class="fa-solid fa-sliders"></i> Opciones <i class="fa-solid fa-chevron-down" style="font-size: 11px;"></i>
                    </button>
                    <div class="dropdown-menu" id="quickMenu">
                        <a href="{{ route('profile.show') }}" class="dropdown-item">
                            <i class="fa-solid fa-id-badge" style="color: var(--primary);"></i> Configurar Mi Perfil
                        </a>
                        @if(Auth::user()->isAdmin())
                        <a href="{{ route('usuarios.index') }}" class="dropdown-item">
                            <i class="fa-solid fa-users-gear" style="color: var(--red);"></i> Asignar Roles de Usuarios
                        </a>
                        @endif
                        <div class="dropdown-divider"></div>
                        @if(Auth::user()->isMedico())
                            <a href="{{ route('caballos.create') }}" class="dropdown-item">
                                <i class="fa-solid fa-horse" style="color: var(--primary);"></i> + Nuevo Caballo
                            </a>
                            <a href="{{ route('medicamentos.create') }}" class="dropdown-item">
                                <i class="fa-solid fa-pills" style="color: var(--green);"></i> + Agregar Medicamento
                            </a>
                            <a href="{{ route('tratamientos.create') }}" class="dropdown-item">
                                <i class="fa-solid fa-syringe" style="color: var(--blue);"></i> + Prescribir Tratamiento
                            </a>
                            <a href="{{ route('propietarios.create') }}" class="dropdown-item">
                                <i class="fa-solid fa-user-plus" style="color: var(--amber);"></i> + Registrar Propietario
                            </a>
                            <div class="dropdown-divider"></div>
                        @endif
                        <a href="{{ route('reportes.index') }}" class="dropdown-item">
                            <i class="fa-solid fa-file-invoice-dollar"></i> Reportes y Balances
                        </a>
                        <a href="{{ route('login') }}" target="_blank" class="dropdown-item">
                            <i class="fa-solid fa-lock" style="color: var(--green);"></i> Certificado SSL (HTTPS)
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="content-container">
            @if(session('success'))
                <div class="alert alert-success">
                    <span><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</span>
                    <i class="fa-solid fa-xmark" style="cursor: pointer;" onclick="this.parentElement.remove()"></i>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <span><i class="fa-solid fa-triangle-exclamation"></i> {{ session('error') }}</span>
                    <i class="fa-solid fa-xmark" style="cursor: pointer;" onclick="this.parentElement.remove()"></i>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <div>
                        <div style="font-weight: 800; margin-bottom: 4px;"><i class="fa-solid fa-circle-exclamation"></i> Verifique los siguientes campos:</div>
                        <ul style="margin-left: 20px; font-size: 13px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <i class="fa-solid fa-xmark" style="cursor: pointer;" onclick="this.parentElement.remove()"></i>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleDropdown() {
            document.getElementById('quickMenu').classList.toggle('show');
        }

        function toggleSidebar(forceState) {
            var sidebar = document.getElementById('appSidebar');
            var backdrop = document.getElementById('sidebarBackdrop');
            var shouldOpen = typeof forceState === 'boolean' ? forceState : !sidebar.classList.contains('open');
            sidebar.classList.toggle('open', shouldOpen);
            backdrop.classList.toggle('show', shouldOpen);
            document.body.style.overflow = shouldOpen ? 'hidden' : '';
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                toggleSidebar(false);
            }
        });

        window.onclick = function(event) {
            if (!event.target.closest('.dropdown')) {
                var dropdowns = document.getElementsByClassName("dropdown-menu");
                for (var i = 0; i < dropdowns.length; i++) {
                    dropdowns[i].classList.remove('show');
                }
            }
        }
    </script>
    @yield('scripts')
</body>
</html>