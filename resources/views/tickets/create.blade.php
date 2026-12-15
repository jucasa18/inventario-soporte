@extends('layouts.app')

@section('title', 'Crear ticket de soporte')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Crear ticket de soporte</h1>
            <p class="text-muted mb-0">
                Registra una nueva solicitud de soporte técnico.
            </p>
        </div>

        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">
            Regresar
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los siguientes errores:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header">
            <strong>Información de la solicitud</strong>
        </div>

        <div class="card-body">

            <form action="{{ route('tickets.store') }}" method="POST">
                @csrf

                <div class="row">

                  {{-- Empleado solicitante --}}
                    <div class="col-md-6 mb-3">

                        @if(auth()->user()->role->slug === 'empleado')

                            <label class="form-label">Empleado solicitante</label>

                            <input type="text"
                                class="form-control"
                                value="{{ auth()->user()->name }}"
                                readonly>

                        @else

                            <label for="employee_id" class="form-label">
                                Empleado solicitante
                            </label>

                            <select name="employee_id" id="employee_id"
                                    class="form-select">
                                <option value="">Seleccionar empleado</option>

                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        @selected(old('employee_id') == $employee->id)>
                                        {{ $employee->employee_code }} -
                                        {{ $employee->first_name }}
                                        {{ $employee->last_name }}
                                    </option>
                                @endforeach
                            </select>

                        @endif

                    </div>

                    {{-- Equipo relacionado --}}
                    <div class="col-md-6 mb-3">
                        <label for="equipment_id" class="form-label">
                            Equipo relacionado
                        </label>

                        <select name="equipment_id" id="equipment_id"
                                class="form-select">
                            <option value="">Sin equipo relacionado</option>

                            @foreach ($equipment as $item)
                                <option value="{{ $item->id }}"
                                    @selected(old('equipment_id') == $item->id)>
                                    {{ $item->inventory_number }} -
                                    {{ $item->brand }} {{ $item->model }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Categoría --}}
                    <div class="col-md-6 mb-3">
                        <label for="category_id" class="form-label">
                            Categoría *
                        </label>

                        <select name="category_id" id="category_id"
                                class="form-select" required>
                            <option value="">Seleccionar categoría</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                    ({{ $category->response_time_hours }} horas)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Prioridad --}}
                    <div class="col-md-6 mb-3">
                        <label for="priority" class="form-label">
                            Prioridad *
                        </label>

                        <select name="priority" id="priority"
                                class="form-select" required>
                            @foreach (config('tickets.priorities') as $key => $value)
                                <option value="{{ $key }}"
                                    @selected(old('priority', 'medium') == $key)>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Título --}}
                    <div class="col-12 mb-3">
                        <label for="title" class="form-label">
                            Título del problema *
                        </label>

                        <input type="text" name="title" id="title"
                               class="form-control" maxlength="200"
                               value="{{ old('title') }}"
                               placeholder="Ejemplo: Computadora no enciende"
                               required>
                    </div>

                    {{-- Descripción --}}
                    <div class="col-12 mb-3">
                        <label for="description" class="form-label">
                            Descripción detallada *
                        </label>

                        <textarea name="description" id="description"
                                  class="form-control" rows="5"
                                  placeholder="Describe el problema..."
                                  required>{{ old('description') }}</textarea>
                    </div>

                   {{-- Técnico asignado --}}
                    @if(auth()->user()->role->slug !== 'empleado')

                        <div class="col-md-6 mb-3">

                            <label for="assigned_to" class="form-label">
                                Técnico asignado
                            </label>

                            <select name="assigned_to" id="assigned_to"
                                    class="form-select">

                                <option value="">Pendiente de asignación</option>

                                @foreach ($technicians as $technician)
                                    <option value="{{ $technician->id }}"
                                        @selected(old('assigned_to') == $technician->id)>
                                        {{ $technician->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                    @endif

                <hr>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('tickets.index') }}"
                       class="btn btn-secondary">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Registrar ticket
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection