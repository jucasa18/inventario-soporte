@extends('layouts.app')

@section('title', 'Nueva asignación | Inventario y Soporte')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

    <div>
        <h3 class="mb-1">Nueva asignación</h3>

        <p class="text-muted mb-0">
            Asignar un equipo disponible a un empleado.
        </p>
    </div>

    <a href="{{ route('equipment-assignments.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
        Regresar
    </a>

</div>

@if($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    </div>

@endif

<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">

        <h6 class="mb-0">
            <i class="bi bi-clipboard-check"></i>
            Información de la asignación
        </h6>

    </div>

    <div class="card-body p-4">

        <form action="{{ route('equipment-assignments.store') }}"
              method="POST">

            @csrf

            <div class="row g-3">

                {{-- Equipo --}}
                <div class="col-md-6">

                    <label for="equipment_id" class="form-label fw-semibold">
                        Equipo
                        <span class="text-danger">*</span>
                    </label>

                    <select name="equipment_id"
                            id="equipment_id"
                            class="form-select @error('equipment_id') is-invalid @enderror"
                            required>

                        <option value="">Seleccionar equipo</option>

                        @foreach($equipment as $item)

                            <option value="{{ $item->id }}"
                                @selected(old('equipment_id', $selectedEquipmentId) == $item->id)>

                                {{ $item->inventory_number }}
                                - {{ $item->brand }}
                                {{ $item->model }}

                            </option>

                        @endforeach

                    </select>

                    <div class="form-text">
                        Solo se muestran equipos disponibles.
                    </div>

                </div>

                {{-- Empleado --}}
                <div class="col-md-6">

                    <label for="employee_id" class="form-label fw-semibold">
                        Empleado
                        <span class="text-danger">*</span>
                    </label>

                    <select name="employee_id"
                            id="employee_id"
                            class="form-select @error('employee_id') is-invalid @enderror"
                            required>

                        <option value="">Seleccionar empleado</option>

                        @foreach($employees as $employee)

                            <option value="{{ $employee->id }}"
                                @selected(old('employee_id') == $employee->id)>

                                {{ $employee->employee_code }}
                                - {{ $employee->full_name }}

                            </option>

                        @endforeach

                    </select>

                    <div class="form-text">
                        Solo se muestran empleados activos.
                    </div>

                </div>

                {{-- Fecha --}}
                <div class="col-md-6">

                    <label for="assigned_at" class="form-label fw-semibold">
                        Fecha de asignación
                        <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="assigned_at"
                           id="assigned_at"
                           class="form-control @error('assigned_at') is-invalid @enderror"
                           value="{{ old('assigned_at', now()->format('Y-m-d')) }}"
                           max="{{ now()->format('Y-m-d') }}"
                           required>

                </div>

                {{-- Responsable --}}
                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Registrado por
                    </label>

                    <input type="text"
                           class="form-control bg-light"
                           value="{{ auth()->user()->name }}"
                           readonly>

                </div>

                {{-- Condición de entrega --}}
                <div class="col-12">

                    <label for="condition_on_delivery"
                           class="form-label fw-semibold">

                        Condición física de entrega

                    </label>

                    <textarea name="condition_on_delivery"
                              id="condition_on_delivery"
                              class="form-control"
                              rows="3"
                              maxlength="2000"
                              placeholder="Describe las condiciones del equipo al momento de la entrega.">{{ old('condition_on_delivery') }}</textarea>

                </div>

                {{-- Observaciones --}}
                <div class="col-12">

                    <label for="observations"
                           class="form-label fw-semibold">
                        Observaciones
                    </label>

                    <textarea name="observations"
                              id="observations"
                              class="form-control"
                              rows="4"
                              maxlength="5000"
                              placeholder="Accesorios entregados, detalles adicionales o comentarios.">{{ old('observations') }}</textarea>

                </div>

            </div>

            <div class="alert alert-info mt-4">

                <i class="bi bi-info-circle"></i>

                Al registrar la asignación, el equipo cambiará
                automáticamente al estado Asignado.

            </div>

            {{-- Botones --}}
            <div class="d-flex justify-content-end gap-2 mt-4">

                <a href="{{ route('equipment-assignments.index') }}"
                   class="btn btn-outline-secondary">
                    Cancelar
                </a>

                <button type="submit" class="btn btn-primary">

                    <i class="bi bi-person-check"></i>
                    Registrar asignación

                </button>

            </div>

        </form>

    </div>

</div>

@endsection