@extends('layouts.app')

@section('title', 'Editar equipo')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Editar equipo</h1>
            <p class="text-muted mb-0">
                Modificar la información del equipo {{ $equipment->inventory_number }}.
            </p>
        </div>

        <a href="{{ route('equipment.show', $equipment) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver al detalle
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Hay errores en el formulario:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('equipment.update', $equipment) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Identificación --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-upc-scan me-2"></i>
                    Identificación del equipo
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Número de inventario *</label>
                        <input type="text" name="inventory_number"
                            class="form-control @error('inventory_number') is-invalid @enderror"
                            value="{{ old('inventory_number', $equipment->inventory_number) }}"
                            required maxlength="50">
                        @error('inventory_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Número de serie</label>
                        <input type="text" name="serial_number"
                            class="form-control @error('serial_number') is-invalid @enderror"
                            value="{{ old('serial_number', $equipment->serial_number) }}"
                            maxlength="100">
                        @error('serial_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Categoría *</label>
                        <select name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Seleccionar categoría</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $equipment->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tipo de equipo *</label>
                        <select name="equipment_type"
                            class="form-select @error('equipment_type') is-invalid @enderror" required>
                            <option value="">Seleccionar tipo</option>
                            @foreach([
                                'Computadora de escritorio',
                                'Laptop',
                                'Servidor',
                                'Monitor',
                                'Impresora',
                                'Escáner',
                                'Proyector',
                                'Equipo de red',
                                'Teléfono',
                                'Otro'
                            ] as $type)
                                <option value="{{ $type }}"
                                    {{ old('equipment_type', $equipment->equipment_type) == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                        @error('equipment_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Marca</label>
                        <input type="text" name="brand" class="form-control"
                            value="{{ old('brand', $equipment->brand) }}" maxlength="100">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Modelo</label>
                        <input type="text" name="model" class="form-control"
                            value="{{ old('model', $equipment->model) }}" maxlength="150">
                    </div>
                </div>
            </div>
        </div>

        {{-- Características técnicas --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-cpu me-2"></i>
                    Características técnicas
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Procesador</label>
                        <input type="text" name="processor" class="form-control"
                            value="{{ old('processor', $equipment->processor) }}" maxlength="150">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Memoria RAM</label>
                        <input type="text" name="ram" class="form-control"
                            value="{{ old('ram', $equipment->ram) }}" maxlength="50">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Almacenamiento</label>
                        <input type="text" name="storage" class="form-control"
                            value="{{ old('storage', $equipment->storage) }}" maxlength="100">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Sistema operativo</label>
                        <input type="text" name="operating_system" class="form-control"
                            value="{{ old('operating_system', $equipment->operating_system) }}"
                            maxlength="100">
                    </div>
                </div>
            </div>
        </div>

        {{-- Estado y ubicación --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-clipboard-check me-2"></i>
                    Estado y ubicación
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Condición física *</label>
                        <select name="physical_condition" class="form-select" required>
                            @foreach([
                                'new' => 'Nuevo',
                                'good' => 'Bueno',
                                'regular' => 'Regular',
                                'damaged' => 'Dañado'
                            ] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('physical_condition', $equipment->physical_condition) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Estado operativo *</label>
                       <select name="status"
                                    id="status"
                                    class="form-select"
                                    required>

                                @if($hasActiveAssignment)

                                    <option value="assigned" selected>
                                        Asignado
                                    </option>

                                @else

                                    <option value="">Seleccionar estado</option>

                                    <option value="available"
                                        @selected(old('status', $equipment->status) === 'available')>
                                        Disponible
                                    </option>

                                    <option value="maintenance"
                                        @selected(old('status', $equipment->status) === 'maintenance')>
                                        Mantenimiento
                                    </option>

                                    <option value="unavailable"
                                        @selected(old('status', $equipment->status) === 'unavailable')>
                                        No disponible
                                    </option>

                                    <option value="retired"
                                        @selected(old('status', $equipment->status) === 'retired')>
                                        Retirado
                                    </option>

                                @endif

                            </select>

                            @if($hasActiveAssignment)

                                <div class="form-text text-warning">

                                    <i class="bi bi-lock"></i>

                                    El estado está protegido porque el equipo tiene una
                                    asignación activa. Registra su devolución para modificarlo.

                                </div>

                            @endif
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Ubicación</label>
                        <input type="text" name="location" class="form-control"
                            value="{{ old('location', $equipment->location) }}" maxlength="150">
                    </div>
                </div>
            </div>
        </div>

        {{-- Adquisición --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-receipt me-2"></i>
                    Información de adquisición
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Fecha de compra</label>
                        <input type="date" name="purchase_date" class="form-control"
                            value="{{ old('purchase_date', $equipment->purchase_date?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Vencimiento de garantía</label>
                        <input type="date" name="warranty_expiration" class="form-control"
                            value="{{ old('warranty_expiration', $equipment->warranty_expiration?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Proveedor</label>
                        <input type="text" name="supplier" class="form-control"
                            value="{{ old('supplier', $equipment->supplier) }}" maxlength="150">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Precio de compra</label>
                        <input type="number" name="purchase_price" class="form-control"
                            value="{{ old('purchase_price', $equipment->purchase_price) }}"
                            min="0" step="0.01">
                    </div>
                </div>
            </div>
        </div>

        {{-- Descripción y observaciones --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-card-text me-2"></i>
                    Descripción y observaciones
                </h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $equipment->description) }}</textarea>
                </div>

                <div>
                    <label class="form-label">Observaciones</label>
                    <textarea name="observations" rows="3" class="form-control">{{ old('observations', $equipment->observations) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Botones --}}
        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('equipment.show', $equipment) }}"
                class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Guardar cambios
            </button>
        </div>

    </form>
</div>
@endsection