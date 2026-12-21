@extends('layouts.app')

@section('title', 'Editar consumible')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('consumables.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i> Volver al inventario
        </a>

        <h2 class="fw-bold mb-1">Editar consumible</h2>
        <p class="text-muted mb-0">
            Actualiza la información de {{ $consumable->name }}.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los siguientes campos:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('consumables.update', $consumable) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Información general</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Código <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            name="code"
                            class="form-control"
                            value="{{ old('code', $consumable->code) }}"
                            maxlength="50"
                            required
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $consumable->name) }}"
                            maxlength="150"
                            required
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Categoría <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Selecciona una categoría</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('category_id', $consumable->category_id) == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Descripción</label>
                        <textarea
                            name="description"
                            class="form-control"
                            rows="3"
                        >{{ old('description', $consumable->description) }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Control de existencias</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Unidad de medida <span class="text-danger">*</span></label>
                        <select name="unit" class="form-select" required>
                            @foreach(['pieza', 'caja', 'paquete', 'litro', 'metro', 'kilogramo', 'rollo', 'otro'] as $unit)
                                <option
                                    value="{{ $unit }}"
                                    @selected(old('unit', $consumable->unit) == $unit)
                                >
                                    {{ ucfirst($unit) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Existencia actual</label>
                        <input
                            type="text"
                            class="form-control"
                            value="{{ number_format($consumable->stock, 2) }} {{ $consumable->unit }}"
                            disabled
                        >
                        <small class="text-muted">
                            Para modificar existencias utiliza el módulo de movimientos.
                        </small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Stock mínimo <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            name="minimum_stock"
                            class="form-control"
                            value="{{ old('minimum_stock', $consumable->minimum_stock) }}"
                            min="0"
                            step="0.01"
                            required
                        >
                    </div>

                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Información de compra y almacenamiento</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Costo unitario</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input
                                type="number"
                                name="unit_cost"
                                class="form-control"
                                value="{{ old('unit_cost', $consumable->unit_cost) }}"
                                min="0"
                                step="0.01"
                            >
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Proveedor</label>
                        <input
                            type="text"
                            name="supplier"
                            class="form-control"
                            value="{{ old('supplier', $consumable->supplier) }}"
                            maxlength="150"
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Ubicación</label>
                        <input
                            type="text"
                            name="location"
                            class="form-control"
                            value="{{ old('location', $consumable->location) }}"
                            maxlength="150"
                        >
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Estado <span class="text-danger">*</span></label>
                        <select name="is_active" class="form-select" required>
                            <option value="1" @selected(old('is_active', $consumable->is_active ? '1' : '0') == '1')>
                                Activo
                            </option>
                            <option value="0" @selected(old('is_active', $consumable->is_active ? '1' : '0') == '0')>
                                Inactivo
                            </option>
                        </select>
                    </div>

                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('consumables.index') }}" class="btn btn-outline-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Actualizar consumible
            </button>
        </div>

    </form>

</div>

@endsection