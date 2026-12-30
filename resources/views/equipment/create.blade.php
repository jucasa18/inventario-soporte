@extends('layouts.app')

@section('title', 'Registrar equipo')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-plus-circle me-2"></i>
                Registrar equipo
            </h2>
            <p class="text-muted mb-0">
                Registra un nuevo equipo en el inventario.
            </p>
        </div>

        <a href="{{ route('equipment.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Volver
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los siguientes errores:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('equipment.store') }}">
        @csrf

        {{-- Identificación --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-upc-scan me-2"></i>
                    Identificación del equipo
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">
                            Número de inventario *
                        </label>
                        <input type="text"
                               name="inventory_number"
                               class="form-control"
                               value="{{ old('inventory_number') }}"
                               maxlength="50"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Número de serie</label>
                        <input type="text"
                               name="serial_number"
                               class="form-control"
                               value="{{ old('serial_number') }}"
                               maxlength="100">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Categoría *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Seleccionar categoría</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tipo de equipo *</label>
                        <select name="equipment_type" class="form-select" required>
                            <option value="">Seleccionar tipo</option>

                            @foreach([
                                'Computadora de escritorio',
                                'Laptop',
                                'Servidor',
                                'Monitor',
                                'Impresora',
                                'Escáner',
                                'Teléfono',
                                'Tablet',
                                'Equipo de red',
                                'Otro'
                            ] as $type)
                                <option value="{{ $type }}"
                                    @selected(old('equipment_type') === $type)>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Marca</label>
                        <input type="text"
                               name="brand"
                               class="form-control"
                               value="{{ old('brand') }}"
                               maxlength="100">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Modelo</label>
                        <input type="text"
                               name="model"
                               class="form-control"
                               value="{{ old('model') }}"
                               maxlength="150">
                    </div>

                </div>
            </div>
        </div>

        {{-- Características técnicas --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-cpu me-2"></i>
                    Características técnicas
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Procesador</label>
                        <input type="text"
                               name="processor"
                               class="form-control"
                               value="{{ old('processor') }}"
                               placeholder="Ej. Intel Core i5">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Memoria RAM</label>
                        <input type="text"
                               name="ram"
                               class="form-control"
                               value="{{ old('ram') }}"
                               placeholder="Ej. 16 GB">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Almacenamiento</label>
                        <input type="text"
                               name="storage"
                               class="form-control"
                               value="{{ old('storage') }}"
                               placeholder="Ej. SSD 512 GB">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Sistema operativo</label>
                        <input type="text"
                               name="operating_system"
                               class="form-control"
                               value="{{ old('operating_system') }}"
                               placeholder="Ej. Windows 11 Pro">
                    </div>

                </div>
            </div>
        </div>

        {{-- Estado y ubicación --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-geo-alt me-2"></i>
                    Estado y ubicación
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Condición física *</label>
                        <select name="physical_condition" class="form-select" required>
                            <option value="new" @selected(old('physical_condition', 'good') === 'new')>
                                Nuevo
                            </option>
                            <option value="good" @selected(old('physical_condition', 'good') === 'good')>
                                Bueno
                            </option>
                            <option value="regular" @selected(old('physical_condition') === 'regular')>
                                Regular
                            </option>
                            <option value="damaged" @selected(old('physical_condition') === 'damaged')>
                                Dañado
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Estado operativo *</label>
                        <select name="status"
                                id="status"
                                class="form-select"
                                required>

                            <option value="">Seleccionar estado</option>

                            <option value="available" @selected(old('status') === 'available')>
                                Disponible
                            </option>

                            <option value="maintenance" @selected(old('status') === 'maintenance')>
                                Mantenimiento
                            </option>

                            <option value="unavailable" @selected(old('status') === 'unavailable')>
                                No disponible
                            </option>

                            <option value="retired" @selected(old('status') === 'retired')>
                                Retirado
                            </option>

                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Ubicación</label>
                        <input type="text"
                               name="location"
                               class="form-control"
                               value="{{ old('location') }}"
                               placeholder="Ej. Oficina de sistemas">
                    </div>

                </div>
            </div>
        </div>

        {{-- Información de compra --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-cart-check me-2"></i>
                    Información de adquisición
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Fecha de compra</label>
                        <input type="date"
                               name="purchase_date"
                               class="form-control"
                               value="{{ old('purchase_date') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Vencimiento de garantía</label>
                        <input type="date"
                               name="warranty_expiration"
                               class="form-control"
                               value="{{ old('warranty_expiration') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Proveedor</label>
                        <input type="text"
                               name="supplier"
                               class="form-control"
                               value="{{ old('supplier') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Precio de compra</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number"
                                   name="purchase_price"
                                   class="form-control"
                                   value="{{ old('purchase_price') }}"
                                   min="0"
                                   step="0.01">
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Información adicional --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-card-text me-2"></i>
                    Información adicional
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Descripción</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="3">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Observaciones</label>
                        <textarea name="observations"
                                  class="form-control"
                                  rows="3">{{ old('observations') }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        {{-- Botones --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('equipment.index') }}"
               class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Guardar equipo
            </button>

        </div>

    </form>

</div>

@endsection