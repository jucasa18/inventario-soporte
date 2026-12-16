@extends('layouts.app')

@section('title', 'Administración de usuarios')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Administración de usuarios</h2>
            <p class="text-muted mb-0">
                Consulta y administra las cuentas de acceso al sistema.
            </p>
        </div>
    </div>

    {{-- Mensaje de operación exitosa --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Buscador y filtros --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('users.index') }}" method="GET" id="userSearchForm">
                <div class="row g-3 align-items-end">

                    {{-- Buscar usuario --}}
                    <div class="col-md-5">
                        <label for="userSearch" class="form-label fw-semibold">
                            Buscar usuario
                        </label>
                        <input
                            type="text"
                            name="search"
                            id="userSearch"
                            class="form-control"
                            placeholder="Nombre, correo o número de empleado..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    {{-- Estado --}}
                    <div class="col-md-3">
                        <label for="userStatus" class="form-label fw-semibold">
                            Estado
                        </label>
                        <select name="status" id="userStatus" class="form-select">
                            <option value="">Todos los estados</option>
                            <option value="1" @selected(request('status') === '1')>
                                Activos
                            </option>
                            <option value="0" @selected(request('status') === '0')>
                                Inactivos
                            </option>
                        </select>
                    </div>

                    {{-- Rol --}}
                    <div class="col-md-3">
                        <label for="userRole" class="form-label fw-semibold">
                            Rol
                        </label>
                        <select name="role_id" id="userRole" class="form-select">
                            <option value="">Todos los roles</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}"
                                    @selected(request('role_id') == $role->id)>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Limpiar filtros --}}
                    <div class="col-md-1">
                        <a href="{{ route('users.index') }}"
                        class="btn btn-outline-secondary w-100"
                        title="Limpiar filtros">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Tabla de usuarios --}}
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Correo electrónico</th>
                            <th>Empleado</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($users as $user)

                            <tr>
                                <td>{{ $user->id }}</td>

                                <td>
                                    {{ $user->name }}
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td>
                                    {{ $user->employee?->employee_code ?? 'Sin empleado asociado' }}
                                </td>

                                <td>
                                    {{ $user->role?->name ?? 'Sin rol' }}
                                </td>

                                <td>
                                    @if($user->is_active)
                                        <span class="badge bg-success">
                                            Activo
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Inactivo
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('users.edit', $user) }}"
                                       class="btn btn-sm btn-primary">
                                        Administrar
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    No hay usuarios registrados.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Paginación --}}
            <div class="mt-3">
                {{ $users->links() }}
            </div>

        </div>
    </div>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('userSearchForm');
    const search = document.getElementById('userSearch');
    const status = document.getElementById('userStatus');
    const role = document.getElementById('userRole');

    let timeout = null;

    // Buscar automáticamente después de 500 milisegundos.
    search.addEventListener('input', function () {
        clearTimeout(timeout);
        timeout = setTimeout(() => form.submit(), 500);
    });

    // Aplicar filtros inmediatamente.
    status.addEventListener('change', () => form.submit());
    role.addEventListener('change', () => form.submit());
});
</script>

@endsection