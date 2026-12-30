<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Inventario y Soporte')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f1f5f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #172554;
            color: white;
            padding: 25px 15px;
        }

        .sidebar-brand {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            padding: 10px 5px 20px;
            color: white;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 10px;
            margin: 10px 0 18px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 10px;
        }

        .sidebar-avatar {
            width: 42px;
            height: 42px;
            min-width: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #3b82f6;
            color: white;
            font-size: 20px;
            font-weight: bold;
            border-radius: 50%;
        }

        .sidebar-user-info {
            min-width: 0;
        }

        .sidebar-user-name {
            color: white;
            font-size: 13px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .sidebar-user-info small {
            color: #94a3b8;
            font-size: 11px;
        }

        .sidebar-section {
            color: #94a3b8;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 22px 12px 8px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 11px 13px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all .2s ease;
        }

        .sidebar a i {
            font-size: 18px;
            width: 22px;
            text-align: center;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #1e40af;
            color: white;
        }

        .sidebar-divider {
            border-color: #334155;
            margin: 20px 0;
        }

        .sidebar-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            padding: 11px;
            border-radius: 8px;
        }

        .main-content {
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .06);
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
        }
    </style>

    @stack('styles')

</head>

<body>

    <div class="container-fluid">
        <div class="row">

            {{-- Menú lateral --}}
            <aside class="col-md-2 sidebar">

                <div class="sidebar-brand">
                    <i class="bi bi-pc-display-horizontal me-2"></i>
                    Inventario y Soporte
                </div>

                {{-- Todo el menú requiere una sesión activa --}}
                @auth

                    {{-- Información del usuario conectado --}}
                    <div class="sidebar-user">

                        <div class="sidebar-avatar">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>

                        <div class="sidebar-user-info">
                            <div class="sidebar-user-name">
                                {{ auth()->user()->name }}
                            </div>

                            <small>
                                {{ auth()->user()->role?->name ?? 'Usuario' }}
                            </small>
                        </div>

                    </div>

                    <hr class="sidebar-divider">

                    {{-- Principal --}}
                    <div class="sidebar-section">Principal</div>

                    @if(auth()->user()->role?->slug === 'administrador')

                        <a href="{{ route('dashboard') }}"
                           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="bi bi-house-door"></i>
                            Inicio
                        </a>

                    @elseif(auth()->user()->role?->slug === 'supervisor')

                        <a href="{{ route('supervisor.dashboard') }}"
                           class="{{ request()->routeIs('supervisor.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-house-door"></i>
                            Inicio
                        </a>

                    @elseif(auth()->user()->role?->slug === 'tecnico-soporte')

                        <a href="{{ route('tecnico.dashboard') }}"
                           class="{{ request()->routeIs('tecnico.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-house-door"></i>
                            Inicio
                        </a>

                    @elseif(auth()->user()->role?->slug === 'empleado')

                        <a href="{{ route('empleado.dashboard') }}"
                           class="{{ request()->routeIs('empleado.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-house-door"></i>
                            Inicio
                        </a>

                    @endif

                    {{-- Gestión de personal --}}
                    @if(in_array(auth()->user()->role?->slug, ['administrador', 'supervisor']))

                        <div class="sidebar-section">Gestión de personal</div>

                        <a href="{{ route('employees.index') }}"
                           class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            Empleados
                        </a>

                        @if(auth()->user()->role?->slug === 'administrador')

                            <a href="{{ route('users.index') }}"
                               class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <i class="bi bi-person-gear"></i>
                                Usuarios
                            </a>

                        @endif

                    @endif

                    {{-- Soporte técnico --}}
                    <div class="sidebar-section">Soporte técnico</div>

                    <a href="{{ route('tickets.index') }}"
                       class="{{ request()->routeIs('tickets.*') ? 'active' : '' }}">

                        <i class="bi bi-ticket-perforated"></i>

                        @if(auth()->user()->role?->slug === 'empleado')
                            Mis tickets
                        @else
                            Tickets
                        @endif

                    </a>

                   {{-- Administración --}}


                    {{-- Equipos personales --}}
                    @if(auth()->user()->role?->slug === 'empleado')

                        <a href="{{ route('empleado.equipment.index') }}"
                        class="{{ request()->routeIs('empleado.equipment.*') ? 'active' : '' }}">

                            <i class="bi bi-pc-display"></i>
                            Mis equipos

                        </a>

                    @endif

                     {{-- Inventario --}}
                        @if(in_array(auth()->user()->role?->slug, [
                            'administrador',
                            'supervisor',
                            'tecnico-soporte'
                        ]))

                            <div class="sidebar-section">Inventario</div>

                            <a href="{{ route('consumables.index') }}"
                            class="{{ request()->routeIs('consumables.*') ? 'active' : '' }}">
                                <i class="bi bi-box-seam"></i>
                                Consumibles
                            </a>

                            <a href="{{ route('equipment.index') }}"
                            class="{{ request()->routeIs('equipment.*') ? 'active' : '' }}">
                                <i class="bi bi-pc-display"></i>
                                Equipos
                            </a>

                            @if(in_array(auth()->user()->role?->slug, [
                                'administrador',
                                'supervisor'
                            ]))

                                <a href="{{ route('equipment-assignments.index') }}"
                                class="{{ request()->routeIs('equipment-assignments.*') ? 'active' : '' }}">
                                    <i class="bi bi-person-check"></i>
                                    Asignaciones de equipos
                                </a>

                                <a href="{{ route('equipment-categories.index') }}"
                                class="{{ request()->routeIs('equipment-categories.*') ? 'active' : '' }}">
                                    <i class="bi bi-tags"></i>
                                    Categorías de equipos
                                </a>

                                <a href="{{ route('consumable-categories.index') }}"
                                class="{{ request()->routeIs('consumable-categories.*') ? 'active' : '' }}">
                                    <i class="bi bi-tags"></i>
                                    Categorías de consumibles
                                </a>

                            @endif

@endif





                    @if(auth()->user()->role?->slug === 'administrador')

                        <div class="sidebar-section">Administración</div>

                        <a href="{{ route('emails.history') }}"
                        class="{{ request()->routeIs('emails.history') ? 'active' : '' }}">
                            <i class="bi bi-envelope"></i>
                            Historial de correos
                        </a>

                        <a href="{{ route('sessions.index') }}"
                        class="{{ request()->routeIs('sessions.*') ? 'active' : '' }}">
                            <i class="bi bi-display"></i>
                            Sesiones activas
                        </a>

                    @endif

                    {{-- Cuenta --}}
                    <hr class="sidebar-divider">

                    <div class="sidebar-section">Mi cuenta</div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="btn btn-outline-light sidebar-logout">
                            <i class="bi bi-box-arrow-right"></i>
                            Cerrar sesión
                        </button>
                    </form>

                @endauth

            </aside>

            {{-- Contenido principal --}}
            <main class="col-md-10 main-content">

                @yield('content')

            </main>

        </div>
    </div>

    @stack('scripts')

</body>
</html>