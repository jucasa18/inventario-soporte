@extends('layouts.app')

@section('title', 'Mantenimiento | Inventario y Soporte')

@section('content')

@php

    $isManager = in_array(auth()->user()->role?->slug, [
        'administrador',
        'supervisor'
    ]);

    $indicators = [
        ['Total', $totalMaintenance, 'primary', 'bi-clipboard-data'],
        ['Programados', $scheduledMaintenance, 'info', 'bi-calendar-check'],
        ['En proceso', $inProgressMaintenance, 'warning', 'bi-tools'],
        ['Finalizados', $completedMaintenance, 'success', 'bi-check-circle'],
        ['Vencidos', $overdueMaintenance, 'danger', 'bi-calendar-x'],
    ];

    $statuses = [
        'scheduled' => ['Programado', 'info'],
        'in_progress' => ['En proceso', 'warning'],
        'completed' => ['Finalizado', 'success'],
        'cancelled' => ['Cancelado', 'secondary'],
    ];

    $types = [
        'preventive' => 'Preventivo',
        'corrective' => 'Correctivo',
    ];

@endphp

{{-- Encabezado --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>

        <h3 class="mb-1">Mantenimiento de equipos</h3>

        <p class="text-muted mb-0">
            Control de mantenimientos preventivos y correctivos.
        </p>

    </div>

    @if($isManager)

        <a href="{{ route('maintenance.create') }}"
           class="btn btn-primary ms-auto">

            <i class="bi bi-plus-circle"></i>
            Programar mantenimiento

        </a>

    @endif

</div>

{{-- Indicadores --}}
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-5 g-3 mb-4">

    @foreach($indicators as [$label, $value, $color, $icon])

        <div class="col">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>

                        <p class="text-muted small mb-1">
                            {{ $label }}
                        </p>

                        <h3 class="text-{{ $color }} mb-0">
                            {{ $value }}
                        </h3>

                    </div>

                    <i class="bi {{ $icon }} fs-2 text-{{ $color }}"></i>

                </div>

            </div>

        </div>

    @endforeach

</div>

<div class="card border-0 shadow-sm">

    {{-- Buscador y filtros --}}
    <div class="card-header bg-white py-3">

        <form action="{{ route('maintenance.index') }}"
              method="GET">

            <div class="row g-2 align-items-center">

                <div class="col-lg-4">

                    <div class="input-group">

                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Buscar equipo, técnico o descripción..."
                               oninput="clearTimeout(this.searchTimer); this.searchTimer = setTimeout(() => this.form.submit(), 800)">

                    </div>

                </div>

                <div class="col-lg-2">

                    <select name="maintenance_type"
                            class="form-select"
                            onchange="this.form.submit()">

                        <option value="">Todos los tipos</option>

                        @foreach($types as $value => $label)

                            <option value="{{ $value }}"
                                @selected(request('maintenance_type') === $value)>

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-lg-2">

                    <select name="status"
                            class="form-select"
                            onchange="this.form.submit()">

                        <option value="">Todos los estados</option>

                        @foreach($statuses as $value => [$label, $color])

                            <option value="{{ $value }}"
                                @selected(request('status') === $value)>

                                {{ $label }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-lg-2">

                    <div class="form-check">

                        <input type="checkbox"
                               name="overdue"
                               id="overdue"
                               value="1"
                               class="form-check-input"
                               @checked(request()->boolean('overdue'))
                               onchange="this.form.submit()">

                        <label for="overdue" class="form-check-label">
                            Solo vencidos
                        </label>

                    </div>

                </div>

                <div class="col-lg-2">

                    <a href="{{ route('maintenance.index') }}"
                       class="btn btn-outline-secondary w-100">

                        <i class="bi bi-x-circle"></i>
                        Limpiar

                    </a>

                </div>

            </div>

        </form>

    </div>

    {{-- Tabla --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th>Folio</th>
                    <th>Equipo</th>
                    <th>Tipo</th>
                    <th>Técnico responsable</th>
                    <th>Fecha programada</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>

                </tr>

            </thead>

            <tbody>

                @forelse($maintenanceRecords as $maintenance)

                    @php

                        $status = $statuses[$maintenance->status]
                            ?? [$maintenance->status, 'secondary'];

                        $isOverdue = $maintenance->status === 'scheduled'
                            && $maintenance->scheduled_date
                            && $maintenance->scheduled_date->lt(today());

                    @endphp

                    <tr>

                        <td class="fw-semibold">
                            MTO-{{ str_pad($maintenance->id, 6, '0', STR_PAD_LEFT) }}
                        </td>

                        <td>

                            <div class="fw-semibold">

                                {{ $maintenance->equipment?->inventory_number ?? 'No disponible' }}

                            </div>

                            <small class="text-muted">

                                {{ $maintenance->equipment?->brand }}
                                {{ $maintenance->equipment?->model }}

                            </small>

                        </td>

                        <td>

                            {{ $types[$maintenance->maintenance_type] ?? $maintenance->maintenance_type }}

                        </td>

                        <td>

                            {{ $maintenance->technician?->name ?? 'Sin técnico' }}

                        </td>

                        <td>

                            {{ $maintenance->scheduled_date?->format('d/m/Y') ?? 'No definida' }}

                        </td>

                        <td>

                            <span class="badge bg-{{ $status[1] }} {{ in_array($status[1], ['warning', 'info']) ? 'text-dark' : '' }}">

                                {{ $status[0] }}

                            </span>

                            @if($isOverdue)

                                <span class="badge bg-danger">
                                    Vencido
                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <a href="{{ route('maintenance.show', $maintenance) }}"
                               class="btn btn-sm btn-outline-info"
                               title="Consultar mantenimiento">

                                <i class="bi bi-eye"></i>

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7"
                            class="text-center text-muted py-5">

                            <i class="bi bi-tools fs-1 d-block mb-2"></i>

                            No se encontraron mantenimientos.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @if($maintenanceRecords->hasPages())

        <div class="card-footer bg-white">

            {{ $maintenanceRecords->links() }}

        </div>

    @endif

</div>

@endsection