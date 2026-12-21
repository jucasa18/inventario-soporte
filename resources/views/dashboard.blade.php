@extends('layouts.app')

@section('title', 'Dashboard | Inventario y Soporte')

@section('content')

<!-- Encabezado -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

    <div>
        <h3 class="fw-bold">Panel principal</h3>

        <p class="text-muted mb-0">
            Bienvenido, {{ Auth::user()->name }}
        </p>
    </div>

    <span class="badge bg-primary">
        Administrador
    </span>

</div>

<!-- Indicadores generales -->
<div class="row g-4">

    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <h6 class="text-muted">Equipos registrados</h6>
            <div class="stat-number text-primary">0</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <h6 class="text-muted">Tickets abiertos</h6>
            <div class="stat-number text-warning">0</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <h6 class="text-muted">Empleados</h6>
            <div class="stat-number text-success">0</div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card p-3 h-100">
            <h6 class="text-muted">Mantenimientos</h6>
            <div class="stat-number text-danger">0</div>
        </div>
    </div>

</div>

<!-- Indicadores de consumibles -->
<div class="row g-4 mt-2">

    <div class="col-md-6">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Consumibles activos</h6>
                    <div class="stat-number text-primary">
                        {{ $totalConsumables }}
                    </div>
                </div>

                <i class="bi bi-box-seam fs-1 text-primary"></i>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted">Consumibles por reabastecer</h6>
                    <div class="stat-number text-danger">
                        {{ $lowStockCount }}
                    </div>
                </div>

                <i class="bi bi-exclamation-triangle fs-1 text-danger"></i>
            </div>
        </div>
    </div>

</div>

<!-- Alertas de reabastecimiento -->
<div class="card stat-card mt-4">

    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <h5 class="fw-bold mb-0">
                <i class="bi bi-exclamation-triangle text-danger me-2"></i>
                Alertas de reabastecimiento
            </h5>

            <a href="{{ route('consumables.index', ['stock_status' => 'low']) }}"
               class="btn btn-sm btn-outline-primary">
                Ver inventario completo
            </a>

        </div>
    </div>

    <div class="card-body p-0">

        @if($lowStockConsumables->count() > 0)

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Consumible</th>
                            <th>Categoría</th>
                            <th>Existencia actual</th>
                            <th>Stock mínimo</th>
                            <th>Proveedor</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($lowStockConsumables as $consumable)

                            <tr>
                                <td class="fw-semibold">
                                    {{ $consumable->code }}
                                </td>

                                <td>
                                    {{ $consumable->name }}
                                </td>

                                <td>
                                    {{ $consumable->category->name ?? 'Sin categoría' }}
                                </td>

                                <td class="fw-bold text-danger">
                                    {{ number_format($consumable->stock, 2) }}
                                    {{ $consumable->unit }}
                                </td>

                                <td>
                                    {{ number_format($consumable->minimum_stock, 2) }}
                                    {{ $consumable->unit }}
                                </td>

                                <td>
                                    {{ $consumable->supplier ?: 'Sin proveedor' }}
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        Reabastecer
                                    </span>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="text-center py-5">

                <i class="bi bi-check-circle text-success fs-1"></i>

                <h6 class="mt-3 mb-1">
                    Todas las existencias están en niveles adecuados.
                </h6>

                <p class="text-muted mb-0">
                    No hay consumibles que necesiten reabastecimiento.
                </p>

            </div>

        @endif

    </div>

</div>

<!-- Resumen -->
<div class="card stat-card mt-4 p-4">

    <h5>Resumen del sistema</h5>

    <p class="text-muted mb-0">
        Desde este panel podrás administrar el inventario,
        controlar las asignaciones de equipos, gestionar
        solicitudes de soporte técnico y consultar la auditoría.
    </p>

</div>

@endsection