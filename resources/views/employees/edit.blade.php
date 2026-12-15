@extends('layouts.app')

@section('title', 'Editar empleado')

@section('content')

    <div class="mb-4">
        <h3>Editar empleado</h3>
        <p class="text-muted">
            Modifica la información de {{ $employee->full_name }}.
        </p>
    </div>

    <div class="card stat-card">
        <div class="card-body p-4">

            <form action="{{ route('employees.update', $employee) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <!-- Número de empleado -->
                    <div class="col-md-4">
                        <label class="form-label">Número de empleado *</label>
                        <input type="text"
                               name="employee_code"
                               class="form-control @error('employee_code') is-invalid @enderror"
                               value="{{ old('employee_code', $employee->employee_code) }}"
                               maxlength="30"
                               required>
                        @error('employee_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Nombre -->
                    <div class="col-md-4">
                        <label class="form-label">Nombre *</label>
                        <input type="text"
                               name="first_name"
                               class="form-control @error('first_name') is-invalid @enderror"
                               value="{{ old('first_name', $employee->first_name) }}"
                               maxlength="100"
                               required>
                        @error('first_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Apellidos -->
                    <div class="col-md-4">
                        <label class="form-label">Apellidos *</label>
                        <input type="text"
                               name="last_name"
                               class="form-control @error('last_name') is-invalid @enderror"
                               value="{{ old('last_name', $employee->last_name) }}"
                               maxlength="150"
                               required>
                        @error('last_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Correo -->
                    <div class="col-md-4">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $employee->email) }}"
                               maxlength="255">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Teléfono -->
                    <div class="col-md-4">
                        <label class="form-label">Teléfono</label>
                        <input type="text"
                               name="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $employee->phone) }}"
                               maxlength="20">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Puesto -->
                    <div class="col-md-4">
                        <label class="form-label">Puesto</label>
                        <input type="text"
                               name="position"
                               class="form-control @error('position') is-invalid @enderror"
                               value="{{ old('position', $employee->position) }}"
                               maxlength="100">
                        @error('position')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Departamento -->
                    <div class="col-md-4">
                        <label class="form-label">Departamento</label>
                        <select name="department_id"
                                class="form-select @error('department_id') is-invalid @enderror">

                            <option value="">Seleccionar departamento</option>

                            @foreach($departments as $department)
                                <option value="{{ $department->id }}"
                                    {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach

                        </select>
                        @error('department_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Fecha de ingreso -->
                    <div class="col-md-4">
                        <label class="form-label">Fecha de ingreso</label>
                        <input type="date"
                               name="hire_date"
                               class="form-control @error('hire_date') is-invalid @enderror"
                               value="{{ old('hire_date', $employee->hire_date?->format('Y-m-d')) }}">
                        @error('hire_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Estado -->
                    <div class="col-md-4">
                        <label class="form-label">Estado *</label>
                        <select name="status"
                                class="form-select @error('status') is-invalid @enderror"
                                required>

                            <option value="active"
                                {{ old('status', $employee->status) === 'active' ? 'selected' : '' }}>
                                Activo
                            </option>

                            <option value="inactive"
                                {{ old('status', $employee->status) === 'inactive' ? 'selected' : '' }}>
                                Inactivo
                            </option>

                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">

                    <a href="{{ route('employees.index') }}"
                       class="btn btn-secondary">
                        Regresar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Actualizar empleado
                    </button>

                </div>

            </form>

        </div>
    </div>

@endsection