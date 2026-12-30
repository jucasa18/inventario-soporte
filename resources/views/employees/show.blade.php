@extends('layouts.app')

@section('title', 'Detalle del empleado')

@section('content')

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3>Detalle del empleado</h3>
            <p class="text-muted mb-0">
                Información general del personal registrado.
            </p>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('employees.edit', $employee) }}"
               class="btn btn-warning">
                Editar empleado
            </a>

            <a href="{{ route('employees.index') }}"
               class="btn btn-secondary">
                Regresar
            </a>

        </div>

    </div>

    <!-- Información del empleado -->
    <div class="card stat-card">

        <div class="card-header bg-primary text-white">
            Información del empleado
        </div>

        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-md-4">
                    <label class="text-muted">Número de empleado</label>
                    <h6>{{ $employee->employee_code }}</h6>
                </div>

                <div class="col-md-4">
                    <label class="text-muted">Nombre completo</label>
                    <h6>{{ $employee->full_name }}</h6>
                </div>

                <div class="col-md-4">
                    <label class="text-muted">Estado</label>
                    <h6>
                        @if($employee->status === 'active')
                            <span class="badge bg-success">Activo</span>
                        @else
                            <span class="badge bg-secondary">Inactivo</span>
                        @endif
                    </h6>
                </div>

                <div class="col-md-4">
                    <label class="text-muted">Correo electrónico</label>
                    <h6>{{ $employee->email ?? 'Sin correo registrado' }}</h6>
                </div>

                <div class="col-md-4">
                    <label class="text-muted">Teléfono</label>
                    <h6>{{ $employee->phone ?? 'Sin teléfono registrado' }}</h6>
                </div>

                <div class="col-md-4">
                    <label class="text-muted">Puesto</label>
                    <h6>{{ $employee->position ?? 'Sin puesto asignado' }}</h6>
                </div>

                <div class="col-md-4">
                    <label class="text-muted">Departamento</label>
                    <h6>{{ $employee->department?->name ?? 'Sin departamento' }}</h6>
                </div>

                <div class="col-md-4">
                    <label class="text-muted">Fecha de ingreso</label>
                    <h6>
                        {{ $employee->hire_date?->format('d/m/Y') ?? 'Sin fecha registrada' }}
                    </h6>
                </div>

                <div class="col-md-4">
                    <label class="text-muted">Fecha de registro</label>
                    <h6>{{ $employee->created_at?->format('d/m/Y H:i') }}</h6>
                </div>

            </div>

        </div>

    </div>

    {{-- Historial de equipos --}}
<div class="card border-0 shadow-sm mt-4">

    <div class="card-header bg-white py-3">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <h6 class="mb-0">

                <i class="bi bi-pc-display"></i>
                Equipos y resguardos

            </h6>

            <span class="badge bg-success">

                {{ $employee->equipmentAssignments->where('status', 'active')->count() }}
                equipos asignados

            </span>

        </div>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th>Inventario</th>
                    <th>Equipo</th>
                    <th>Fecha de asignación</th>
                    <th>Estado</th>
                    <th class="text-center">Acciones</th>

                </tr>

            </thead>

            <tbody>

                @forelse($employee->equipmentAssignments as $assignment)

                    <tr>

                        <td class="fw-semibold">

                            {{ $assignment->equipment?->inventory_number ?? 'No disponible' }}

                        </td>

                        <td>

                            {{ $assignment->equipment?->brand }}
                            {{ $assignment->equipment?->model }}

                            <div class="small text-muted">

                                {{ $assignment->equipment?->category?->name }}

                            </div>

                        </td>

                        <td>

                            {{ $assignment->assigned_at?->format('d/m/Y') }}

                        </td>

                        <td>

                            @if($assignment->status === 'active')

                                <span class="badge bg-success">
                                    Asignado
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    {{ $assignment->status === 'returned' ? 'Devuelto' : $assignment->status }}
                                </span>

                            @endif

                        </td>

                        <td>

                            <div class="d-flex justify-content-center gap-1">

                                <a href="{{ route('equipment-assignments.show', $assignment) }}"
                                   class="btn btn-sm btn-outline-info"
                                   title="Consultar asignación">

                                    <i class="bi bi-eye"></i>

                                </a>

                                <a href="{{ route('equipment-assignments.pdf', $assignment) }}"
                                   class="btn btn-sm btn-outline-danger"
                                   title="Resguardo PDF"
                                   target="_blank"
                                   rel="noopener">

                                    <i class="bi bi-file-earmark-pdf"></i>

                                </a>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center text-muted py-4">

                            Este empleado no tiene historial de asignaciones.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection