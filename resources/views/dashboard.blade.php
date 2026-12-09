<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Inventario y Soporte</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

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

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background: #1e40af;
            color: white;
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
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Menú lateral -->
        <aside class="col-md-2 sidebar">

            <h5 class="text-center mb-4">
                Inventario y Soporte
            </h5>

            <hr>

            <a href="{{ route('dashboard') }}">Inicio</a>
            <a href="#">Inventario</a>
            <a href="#">Empleados</a>
            <a href="#">Asignaciones</a>
            <a href="#">Tickets</a>
            <a href="#">Mantenimiento</a>
            <a href="#">Reportes</a>
            <a href="#">Auditoría</a>

            <hr>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="btn btn-outline-light w-100">
                    Cerrar sesión
                </button>
            </form>

        </aside>

        <!-- Contenido principal -->
        <main class="col-md-10 main-content">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h3>Panel principal</h3>

                    <p class="text-muted">
                        Bienvenido, {{ Auth::user()->name }}
                    </p>
                </div>

                <span class="badge bg-primary">
                    Administrador
                </span>

            </div>

            <!-- Indicadores -->
            <div class="row g-4">

                <div class="col-md-3">
                    <div class="card stat-card p-3">
                        <h6 class="text-muted">Equipos registrados</h6>
                        <div class="stat-number text-primary">0</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stat-card p-3">
                        <h6 class="text-muted">Tickets abiertos</h6>
                        <div class="stat-number text-warning">0</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stat-card p-3">
                        <h6 class="text-muted">Empleados</h6>
                        <div class="stat-number text-success">0</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stat-card p-3">
                        <h6 class="text-muted">Mantenimientos</h6>
                        <div class="stat-number text-danger">0</div>
                    </div>
                </div>

            </div>

            <!-- Información -->
            <div class="card stat-card mt-4 p-4">

                <h5>Resumen del sistema</h5>

                <p class="text-muted mb-0">
                    Desde este panel podrás administrar el inventario,
                    controlar las asignaciones de equipos, gestionar
                    solicitudes de soporte técnico y consultar la auditoría.
                </p>

            </div>

        </main>

    </div>
</div>

</body>
</html>