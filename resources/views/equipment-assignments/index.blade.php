@extends('layouts.app')

@section('title', 'Asignaciones de equipos | Inventario y Soporte')

@section('content')

{{-- Encabezado --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>
        <h3 class="mb-1">Asignaciones de equipos</h3>
        <p class="text-muted mb-0">
            Administración de resguardos de equipos.
        </p>
    </div>

        <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap ms-auto">

            <a href="{{ route('equipment-assignments.import.create') }}"
            class="btn btn-outline-success">

                <i class="bi bi-file-earmark-excel"></i>
                Importar asignaciones

            </a>

            <a href="{{ route('equipment-assignments.create') }}"
            class="btn btn-primary">

                <i class="bi bi-plus-circle"></i>
                Nueva asignación

            </a>

        </div>

</div>

{{-- Indicadores --}}
<div class="row mb-4">

    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">
                            Total de asignaciones
                        </p>

                        <h3 class="mb-0">{{ $totalAssignments }}</h3>
                    </div>

                    <i class="bi bi-clipboard-data fs-2 text-primary"></i>

                </div>

            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">
                            Asignaciones activas
                        </p>

                        <h3 class="mb-0 text-success">
                            {{ $activeAssignments }}
                        </h3>
                    </div>

                    <i class="bi bi-person-check fs-2 text-success"></i>

                </div>

            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <p class="text-muted mb-1">
                            Equipos devueltos
                        </p>

                        <h3 class="mb-0 text-secondary">
                            {{ $returnedAssignments }}
                        </h3>
                    </div>

                    <i class="bi bi-arrow-return-left fs-2 text-secondary"></i>

                </div>

            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm">

    {{-- Buscador y filtros --}}
    <div class="card-header bg-white py-3">

        <form action="{{ route('equipment-assignments.index') }}"
              method="GET">

            <div class="row g-2 align-items-center">

                <div class="col-md-7">

                    <div class="input-group">

                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control"
                               placeholder="Buscar folio, equipo o empleado..."
                               oninput="clearTimeout(this.searchTimer); this.searchTimer = setTimeout(() => this.form.submit(), 800)">

                    </div>

                </div>

                <div class="col-md-3">

                    <select name="status"
                            class="form-select"
                            onchange="this.form.submit()">

                        <option value="">
                            Todos los estados
                        </option>

                        <option value="active"
                            @selected(request('status') === 'active')>
                            Activa
                        </option>

                        <option value="returned"
                            @selected(request('status') === 'returned')>
                            Devuelta
                        </option>

                    </select>

                </div>

                <div class="col-md-2">

                    <a href="{{ route('equipment-assignments.index') }}"
                       class="btn btn-outline-secondary w-100">

                        <i class="bi bi-x-circle"></i>
                        Limpiar

                    </a>

                </div>

            </div>

        </form>

    </div>

    {{-- Listado --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>
                    <th>Folio</th>
                    <th>Equipo</th>
                    <th>Empleado</th>
                    <th>Fecha de asignación</th>
                    <th>Asignado por</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>
                </tr>

            </thead>

            <tbody>

                @forelse($assignments as $assignment)

                    <tr>

                        <td class="fw-semibold text-break"
                            style="max-width: 200px;">
                            {{ $assignment->assignment_number }}
                        </td>

                        <td>

                            <div class="fw-semibold">
                                {{ $assignment->equipment?->inventory_number ?? 'No disponible' }}
                            </div>

                            <small class="text-muted">
                                {{ $assignment->equipment?->brand }}
                                {{ $assignment->equipment?->model }}
                            </small>

                        </td>

                        <td>

                            <div class="fw-semibold">
                                {{ $assignment->employee?->full_name ?? 'No disponible' }}
                            </div>

                            <small class="text-muted">
                                {{ $assignment->employee?->employee_code }}
                            </small>

                        </td>

                        <td>
                            {{ $assignment->assigned_at?->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $assignment->assignedBy?->name ?? 'No disponible' }}
                        </td>

                        <td>

                            @if($assignment->status === 'active')

                                <span class="badge bg-success">
                                    Activa
                                </span>

                            @elseif($assignment->status === 'returned')

                                <span class="badge bg-secondary">
                                    Devuelta
                                </span>

                            @else

                                <span class="badge bg-warning text-dark">
                                    {{ $assignment->status }}
                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <a href="{{ route('equipment-assignments.show', $assignment) }}"
                               class="btn btn-sm btn-outline-info"
                               title="Consultar asignación">

                                <i class="bi bi-eye"></i>

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7"
                            class="text-center text-muted py-5">

                            <i class="bi bi-clipboard-x fs-1 d-block mb-2"></i>

                            No se encontraron asignaciones.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Paginación --}}
    @if($assignments->hasPages())

        <div class="card-footer bg-white">

            {{ $assignments->links() }}

        </div>

    @endif

</div>

@endsection