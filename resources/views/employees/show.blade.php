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

@endsection