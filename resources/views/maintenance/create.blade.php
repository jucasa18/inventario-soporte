@extends('layouts.app')

@section('title', 'Programar mantenimiento | Inventario y Soporte')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>

        <h3 class="mb-1">Programar mantenimiento</h3>

        <p class="text-muted mb-0">
            Registrar un mantenimiento preventivo o correctivo.
        </p>

    </div>

    <a href="{{ route('maintenance.index') }}"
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

@if($technicians->isEmpty())

    <div class="alert alert-warning">

        <i class="bi bi-exclamation-triangle"></i>

        No hay técnicos de soporte activos para asignar el mantenimiento.

    </div>

@endif

<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">

        <h6 class="mb-0">

            <i class="bi bi-tools"></i>
            Información del mantenimiento

        </h6>

    </div>

    <div class="card-body p-4">

        <form action="{{ route('maintenance.store') }}"
              method="POST">

            @csrf

            <div class="row g-3">

                {{-- Equipo --}}
                <div class="col-md-6">

                    <label for="equipment_id"
                           class="form-label fw-semibold">

                        Equipo
                        <span class="text-danger">*</span>

                    </label>

                    <select name="equipment_id"
                            id="equipment_id"
                            class="form-select"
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

                </div>

                {{-- Técnico --}}
                <div class="col-md-6">

                    <label for="technician_id"
                           class="form-label fw-semibold">

                        Técnico responsable
                        <span class="text-danger">*</span>

                    </label>

                    <select name="technician_id"
                            id="technician_id"
                            class="form-select"
                            required>

                        <option value="">Seleccionar técnico</option>

                        @foreach($technicians as $technician)

                            <option value="{{ $technician->id }}"
                                @selected(old('technician_id') == $technician->id)>

                                {{ $technician->name }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- Tipo de mantenimiento --}}
                <div class="col-md-6">

                    <label for="maintenance_type"
                           class="form-label fw-semibold">

                        Tipo de mantenimiento
                        <span class="text-danger">*</span>

                    </label>

                    <select name="maintenance_type"
                            id="maintenance_type"
                            class="form-select"
                            required>

                        <option value="">Seleccionar tipo</option>

                        <option value="preventive"
                            @selected(old('maintenance_type') === 'preventive')>
                            Preventivo
                        </option>

                        <option value="corrective"
                            @selected(old('maintenance_type') === 'corrective')>
                            Correctivo
                        </option>

                    </select>

                </div>

                {{-- Fecha --}}
                <div class="col-md-6">

                    <label for="scheduled_date"
                           class="form-label fw-semibold">

                        Fecha programada
                        <span class="text-danger">*</span>

                    </label>

                    <input type="date"
                           name="scheduled_date"
                           id="scheduled_date"
                           class="form-control"
                           value="{{ old('scheduled_date', now()->format('Y-m-d')) }}"
                           min="{{ now()->format('Y-m-d') }}"
                           required>

                </div>

                {{-- Descripción --}}
                <div class="col-12">

                    <label for="description"
                           class="form-label fw-semibold">

                        Motivo del mantenimiento
                        <span class="text-danger">*</span>

                    </label>

                    <textarea name="description"
                              id="description"
                              class="form-control"
                              rows="5"
                              maxlength="5000"
                              placeholder="Describe las actividades programadas o el problema que presenta el equipo."
                              required>{{ old('description') }}</textarea>

                </div>

            </div>

            <div class="alert alert-info mt-4">

                <i class="bi bi-info-circle"></i>

                Programar un mantenimiento no modifica el estado
                actual del equipo ni su resguardo.

            </div>

            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('maintenance.index') }}"
                   class="btn btn-outline-secondary">

                    Cancelar

                </a>

                <button type="submit"
                        class="btn btn-primary"
                        @disabled($technicians->isEmpty() || $equipment->isEmpty())>

                    <i class="bi bi-calendar-check"></i>
                    Programar mantenimiento

                </button>

            </div>

        </form>

    </div>

</div>

@endsection