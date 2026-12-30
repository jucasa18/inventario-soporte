@extends('layouts.app')

@section('title', 'Devolver equipo | Inventario y Soporte')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>
        <h3 class="mb-1">Devolución de equipo</h3>

        <p class="text-muted mb-0">
            {{ $assignment->assignment_number }}
        </p>
    </div>

    <a href="{{ route('equipment-assignments.show', $assignment) }}"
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

{{-- Información del resguardo --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">

        <h6 class="mb-0">
            <i class="bi bi-info-circle"></i>
            Información de la asignación
        </h6>

    </div>

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-4">

                <small class="text-muted">Equipo</small>

                <div class="fw-semibold">
                    {{ $assignment->equipment?->inventory_number }}

                    - {{ $assignment->equipment?->brand }}

                    {{ $assignment->equipment?->model }}
                </div>

            </div>

            <div class="col-md-4">

                <small class="text-muted">Empleado</small>

                <div class="fw-semibold">
                    {{ $assignment->employee?->full_name ?? 'No disponible' }}
                </div>

            </div>

            <div class="col-md-4">

                <small class="text-muted">Fecha de asignación</small>

                <div class="fw-semibold">
                    {{ $assignment->assigned_at?->format('d/m/Y') }}
                </div>

            </div>

        </div>

    </div>

</div>

{{-- Formulario --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">

        <h6 class="mb-0">
            <i class="bi bi-arrow-return-left"></i>
            Información de la devolución
        </h6>

    </div>

    <div class="card-body p-4">

        <form action="{{ route('equipment-assignments.return.store', $assignment) }}"
              method="POST">

            @csrf

            <div class="row g-3">

                {{-- Fecha --}}
                <div class="col-md-6">

                    <label for="returned_at" class="form-label fw-semibold">
                        Fecha de devolución
                        <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="returned_at"
                           id="returned_at"
                           class="form-control"
                           value="{{ old('returned_at', now()->format('Y-m-d')) }}"
                           min="{{ $assignment->assigned_at?->format('Y-m-d') }}"
                           max="{{ now()->format('Y-m-d') }}"
                           required>

                </div>

                {{-- Usuario receptor --}}
                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        Recibido por
                    </label>

                    <input type="text"
                           class="form-control bg-light"
                           value="{{ auth()->user()->name }}"
                           readonly>

                </div>

                {{-- Condición física --}}
                <div class="col-md-6">

                    <label for="physical_condition"
                           class="form-label fw-semibold">

                        Condición física
                        <span class="text-danger">*</span>

                    </label>

                    <select name="physical_condition"
                            id="physical_condition"
                            class="form-select"
                            required>

                        <option value="">Seleccionar condición</option>

                        <option value="new"
                            @selected(old('physical_condition') === 'new')>
                            Nuevo
                        </option>

                        <option value="good"
                            @selected(old('physical_condition') === 'good')>
                            Bueno
                        </option>

                        <option value="regular"
                            @selected(old('physical_condition') === 'regular')>
                            Regular
                        </option>

                        <option value="damaged"
                            @selected(old('physical_condition') === 'damaged')>
                            Dañado
                        </option>

                    </select>

                </div>

                {{-- Nuevo estado --}}
                <div class="col-md-6">

                    <label for="equipment_status"
                           class="form-label fw-semibold">

                        Nuevo estado del equipo
                        <span class="text-danger">*</span>

                    </label>

                    <select name="equipment_status"
                            id="equipment_status"
                            class="form-select"
                            required>

                        <option value="">Seleccionar estado</option>

                        <option value="available"
                            @selected(old('equipment_status') === 'available')>
                            Disponible
                        </option>

                        <option value="maintenance"
                            @selected(old('equipment_status') === 'maintenance')>
                            Mantenimiento
                        </option>

                        <option value="unavailable"
                            @selected(old('equipment_status') === 'unavailable')>
                            No disponible
                        </option>

                    </select>

                </div>

                {{-- Accesorios --}}
                <div class="col-12">

                    <label for="returned_accessories"
                           class="form-label fw-semibold">

                        Accesorios devueltos

                    </label>

                    <textarea name="returned_accessories"
                              id="returned_accessories"
                              class="form-control"
                              rows="4"
                              maxlength="3000"
                              placeholder="Cargador&#10;Teclado&#10;Mouse">{{ old('returned_accessories') }}</textarea>

                    <div class="form-text">
                        Registra un accesorio por línea.
                    </div>

                </div>

                {{-- Daños --}}
                <div class="col-12">

                    <label for="damage_description"
                           class="form-label fw-semibold">

                        Descripción de daños

                    </label>

                    <textarea name="damage_description"
                              id="damage_description"
                              class="form-control"
                              rows="3"
                              maxlength="5000"
                              placeholder="Describe los daños encontrados, si existen.">{{ old('damage_description') }}</textarea>

                </div>

                {{-- Observaciones --}}
                <div class="col-12">

                    <label for="observations" class="form-label fw-semibold">
                        Observaciones
                    </label>

                    <textarea name="observations"
                              id="observations"
                              class="form-control"
                              rows="3"
                              maxlength="5000">{{ old('observations') }}</textarea>

                </div>

            </div>

            <div class="alert alert-warning mt-4">

                <i class="bi bi-exclamation-triangle"></i>

                Al registrar la devolución, se cerrará la asignación
                y se actualizará el estado del equipo.

            </div>

            {{-- Botones --}}
            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('equipment-assignments.show', $assignment) }}"
                   class="btn btn-outline-secondary">

                    Cancelar

                </a>

                <button type="submit"
                        class="btn btn-success">

                    <i class="bi bi-check-circle"></i>
                    Registrar devolución

                </button>

            </div>

        </form>

    </div>

</div>

<script>

    function updateReturnFields() {

        const condition = document.getElementById('physical_condition');
        const status = document.getElementById('equipment_status');
        const damage = document.getElementById('damage_description');

        const damaged = condition.value === 'damaged';

        const availableOption = status.querySelector(
            'option[value="available"]'
        );

        availableOption.disabled = damaged;
        damage.required = damaged;

        if (damaged && status.value === 'available') {
            status.value = '';
        }
    }

    document.getElementById('physical_condition')
        .addEventListener('change', updateReturnFields);

    updateReturnFields();

</script>

@endsection