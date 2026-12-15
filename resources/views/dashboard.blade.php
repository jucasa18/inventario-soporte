@extends('layouts.app')

@section('title', 'Dashboard | Inventario y Soporte')

@section('content')

<!-- Encabezado -->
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