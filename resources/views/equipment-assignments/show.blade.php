@extends('layouts.app')

@section('title', 'Detalle de asignación | Inventario y Soporte')

@section('content')

{{-- Encabezado --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>

        <h3 class="mb-1">Detalle de asignación</h3>

        <p class="text-muted mb-0">
            {{ $assignment->assignment_number }}
        </p>

        <a href="{{ route('equipment-assignments.pdf', $assignment) }}"
        class="btn btn-outline-danger"
        target="_blank"
        rel="noopener">

            <i class="bi bi-file-earmark-pdf"></i>
            Resguardo PDF

        </a>

    </div>

    <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap ms-auto">

        @if(
            $assignment->status === 'active'
            && !$assignment->equipmentReturn
            && $assignment->equipment?->status === 'assigned'
        )

            <a href="{{ route('equipment-assignments.return.create', $assignment) }}"
            class="btn btn-warning">

                <i class="bi bi-arrow-return-left"></i>
                Registrar devolución

            </a>

        @endif

        <a href="{{ route('equipment-assignments.index') }}"
        class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i>
            Regresar

        </a>

    </div>

</div>

<div class="row g-3">

    {{-- Información del resguardo --}}
    <div class="col-12">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <h6 class="mb-0">
                    <i class="bi bi-clipboard-check"></i>
                    Información del resguardo
                </h6>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-4">
                        <small class="text-muted">Folio</small>
                        <div class="fw-semibold text-break">
                            {{ $assignment->assignment_number }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">
                            Fecha de asignación
                        </small>

                        <div class="fw-semibold">
                            {{ $assignment->assigned_at?->format('d/m/Y') }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">Registrado por</small>

                        <div class="fw-semibold">
                            {{ $assignment->assignedBy?->name ?? 'No disponible' }}
                        </div>
                    </div>

                    <div class="col-md-2">

                        <small class="text-muted">Estado</small>

                        <div>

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

                        </div>

                    </div>

                </div>

            </div>

        </div>







    </div>

    {{-- Información del equipo --}}
    <div class="col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-white py-3">

                <h6 class="mb-0">
                    <i class="bi bi-pc-display"></i>
                    Equipo asignado
                </h6>

            </div>

            <div class="card-body">

                <table class="table table-sm align-middle">

                    <tbody>

                        <tr>
                            <th>Número de inventario</th>
                            <td>{{ $assignment->equipment?->inventory_number ?? 'No disponible' }}</td>
                        </tr>

                        <tr>
                            <th>Número de serie</th>
                            <td>{{ $assignment->equipment?->serial_number ?? 'No disponible' }}</td>
                        </tr>

                        <tr>
                            <th>Categoría</th>
                            <td>{{ $assignment->equipment?->category?->name ?? 'No disponible' }}</td>
                        </tr>

                        <tr>
                            <th>Marca</th>
                            <td>{{ $assignment->equipment?->brand ?? 'No disponible' }}</td>
                        </tr>

                        <tr>
                            <th>Modelo</th>
                            <td>{{ $assignment->equipment?->model ?? 'No disponible' }}</td>
                        </tr>

                        <tr>
                            <th>Ubicación</th>
                            <td>{{ $assignment->equipment?->location ?? 'No disponible' }}</td>
                        </tr>

                    </tbody>

                </table>

                @if($assignment->equipment)

                    <a href="{{ route('equipment.show', $assignment->equipment) }}"
                       class="btn btn-sm btn-outline-primary">

                        <i class="bi bi-eye"></i>
                        Consultar equipo

                    </a>

                @endif

            </div>

        </div>

    </div>

    {{-- Información del empleado --}}
    <div class="col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-white py-3">

                <h6 class="mb-0">
                    <i class="bi bi-person"></i>
                    Empleado responsable
                </h6>

            </div>

            <div class="card-body">

                <table class="table table-sm align-middle">

                    <tbody>

                        <tr>
                            <th>Número de empleado</th>
                            <td>{{ $assignment->employee?->employee_code ?? 'No disponible' }}</td>
                        </tr>

                        <tr>
                            <th>Nombre</th>
                            <td>{{ $assignment->employee?->full_name ?? 'No disponible' }}</td>
                        </tr>

                        <tr>
                            <th>Departamento</th>
                            <td>{{ $assignment->employee?->department?->name ?? 'No disponible' }}</td>
                        </tr>

                        <tr>
                            <th>Puesto</th>
                            <td>{{ $assignment->employee?->position ?? 'No disponible' }}</td>
                        </tr>

                        <tr>
                            <th>Correo</th>
                            <td>{{ $assignment->employee?->email ?? 'No disponible' }}</td>
                        </tr>

                    </tbody>

                </table>

                @if($assignment->employee)

                    <a href="{{ route('employees.show', $assignment->employee) }}"
                       class="btn btn-sm btn-outline-primary">

                        <i class="bi bi-eye"></i>
                        Consultar empleado

                    </a>

                @endif

            </div>

        </div>

    </div>

    {{-- Condición de entrega --}}
    <div class="col-12">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <h6 class="mb-0">
                    Condición física de entrega
                </h6>

            </div>

            <div class="card-body">

                <div style="white-space: pre-wrap;">{{ $assignment->condition_on_delivery ?? 'Sin información registrada.' }}</div>

            </div>

        </div>

    </div>

    {{-- Observaciones --}}
    <div class="col-12">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <h6 class="mb-0">Observaciones</h6>

            </div>

            <div class="card-body">

                <div style="white-space: pre-wrap;">{{ $assignment->observations ?? 'Sin observaciones.' }}</div>

            </div>

        </div>

    </div>


    <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap ms-auto">

    @if(
        $assignment->status === 'active'
        && !$assignment->equipmentReturn
        && $assignment->equipment?->status === 'assigned'
    )

        <a href="{{ route('equipment-assignments.return.create', $assignment) }}"
           class="btn btn-warning">

            <i class="bi bi-arrow-return-left"></i>
            Registrar devolución

        </a>

    @endif

    <a href="{{ route('equipment-assignments.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left"></i>
        Regresar

    </a>

</div>

</div>

@endsection