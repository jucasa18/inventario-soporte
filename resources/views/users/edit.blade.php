@extends('layouts.app')

@section('title', 'Administrar usuario')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2>Administrar usuario</h2>
        <p class="text-muted">
            Modifica el rol y estado de la cuenta.
        </p>
    </div>

    {{-- Mostrar errores de validación --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            {{-- Información del usuario --}}
            <div class="mb-4">
                <h5>Información de la cuenta</h5>

                <p>
                    <strong>Nombre:</strong>
                    {{ $user->name }}
                </p>

                <p>
                    <strong>Correo:</strong>
                    {{ $user->email }}
                </p>

                <p>
                    <strong>Empleado:</strong>
                    {{ $user->employee?->employee_code ?? 'Sin empleado asociado' }}
                </p>
            </div>

            <hr>

            {{-- Formulario de actualización --}}
            <form action="{{ route('users.update', $user) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- Seleccionar rol --}}
                <div class="mb-3">
                    <label for="role_id" class="form-label">
                        Rol del usuario
                    </label>

                    <select name="role_id"
                            id="role_id"
                            class="form-select"
                            required>

                        @foreach($roles as $role)
                            <option value="{{ $role->id }}"
                                {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                {{ $role->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Estado de la cuenta --}}
                <div class="mb-4">
                    <label for="is_active" class="form-label">
                        Estado de la cuenta
                    </label>

                    <select name="is_active"
                            id="is_active"
                            class="form-select"
                            required>

                        <option value="1"
                            {{ old('is_active', $user->is_active) == 1 ? 'selected' : '' }}>
                            Activo
                        </option>

                        <option value="0"
                            {{ old('is_active', $user->is_active) == 0 ? 'selected' : '' }}>
                            Inactivo
                        </option>

                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    Guardar cambios
                </button>

                <a href="{{ route('users.index') }}"
                   class="btn btn-secondary">
                    Regresar
                </a>

            </form>

        </div>
    </div>

</div>

@endsection