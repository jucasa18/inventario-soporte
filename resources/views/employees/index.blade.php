@extends('layouts.app')

@section('title', 'Empleados | Inventario y Soporte')

@section('content')


{{-- Mostrar credenciales de la cuenta recién creada --}}
@if(session('temporary_password') && session('account_email'))
    <div class="alert alert-warning">
        <h5>Cuenta de acceso creada</h5>

        <p>
            <strong>Correo:</strong>
            {{ session('account_email') }}
        </p>

        <p>
            <strong>Contraseña temporal:</strong>
            <code>{{ session('temporary_password') }}</code>
        </p>

        <p class="mb-0">
            Entrega estas credenciales al empleado.
            La contraseña no se volverá a mostrar.
        </p>
    </div>
@endif




<!-- Encabezado -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3>Administración de empleados</h3>
        <p class="text-muted mb-0">
            Consulta y administra el personal registrado.
        </p>
    </div>

    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        + Registrar empleado
    </a>

</div>

<!-- Mensajes -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<!-- Tabla de empleados -->
<div class="card stat-card">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Número</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Departamento</th>
                        <th>Puesto</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($employees as $employee)

                        <tr>
                            <td>{{ $employee->employee_code }}</td>

                            <td>
                                {{ $employee->full_name }}
                            </td>

                            <td>
                                {{ $employee->email ?? 'Sin correo' }}
                            </td>

                            <td>
                                {{ $employee->department?->name ?? 'Sin departamento' }}
                            </td>

                            <td>
                                {{ $employee->position ?? 'Sin puesto' }}
                            </td>

                            <td>
                                @if($employee->status === 'active')
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                @endif
                            </td>

                            <td class="text-center">

                                <a href="{{ route('employees.show', $employee) }}"
                                   class="btn btn-sm btn-info text-white">
                                    Ver
                                </a>

                                <a href="{{ route('employees.edit', $employee) }}"
                                   class="btn btn-sm btn-warning">
                                    Editar
                                </a>

                                <form action="{{ route('employees.destroy', $employee) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('¿Deseas dar de baja a este empleado?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Baja
                                    </button>

                                </form>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No hay empleados registrados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Paginación -->
        <div class="mt-3">
            {{ $employees->links() }}
        </div>

    </div>

</div>

@endsection