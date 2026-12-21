@extends('layouts.app')

@section('title', 'Registrar movimiento')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Registrar movimiento</h2>
            <p class="text-muted mb-0">{{ $consumable->name }} ({{ $consumable->code }})</p>
        </div>

        <a href="{{ route('consumables.movements.index', $consumable) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Existencias actuales</h5>

                    <h2 class="text-primary fw-bold">
                        {{ number_format($consumable->stock, 2) }}
                        <small class="fs-6">{{ $consumable->unit }}</small>
                    </h2>

                    <p class="text-muted mb-1">
                        Stock mínimo:
                        {{ number_format($consumable->minimum_stock, 2) }}
                    </p>

                    @if ($consumable->needsRestocking())
                        <span class="badge bg-danger">Requiere reabastecimiento</span>
                    @else
                        <span class="badge bg-success">Existencias suficientes</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST"
                          action="{{ route('consumables.movements.store', $consumable) }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tipo de movimiento</label>

                            <select name="type" class="form-select" required>
                                @if (auth()->user()->role->slug !== 'tecnico-soporte')
                                    <option value="entrada"
                                        {{ old('type') === 'entrada' ? 'selected' : '' }}>
                                        Entrada
                                    </option>
                                @endif

                                <option value="salida"
                                    {{ old('type') === 'salida' ? 'selected' : '' }}>
                                    Salida
                                </option>

                                @if (auth()->user()->role->slug !== 'tecnico-soporte')
                                    <option value="ajuste"
                                        {{ old('type') === 'ajuste' ? 'selected' : '' }}>
                                        Ajuste de inventario
                                    </option>
                                @endif
                            </select>

                            <small class="text-muted">
                                El ajuste establece la existencia final del consumible.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" id="quantityLabel">
                                Cantidad
                            </label>

                            <input type="number"
                                   name="quantity"
                                   id="quantity"
                                   class="form-control"
                                   min="0.01"
                                   step="0.01"
                                   value="{{ old('quantity') }}"
                                   required>

                            <small class="text-muted" id="quantityHelp">
                                Indica la cantidad que ingresará o saldrá del inventario.
                            </small>
                        </div>

                        <div class="mb-3" id="unitCostContainer">
                            <label class="form-label fw-semibold">
                                Costo unitario
                            </label>

                            <input type="number"
                                   name="unit_cost"
                                   class="form-control"
                                   min="0"
                                   step="0.01"
                                   value="{{ old('unit_cost') }}">

                            <small class="text-muted">
                                Opcional. Útil para registrar el costo de las entradas.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Referencia
                            </label>

                            <input type="text"
                                   name="reference"
                                   class="form-control"
                                   maxlength="100"
                                   value="{{ old('reference') }}"
                                   placeholder="Ej. Factura, orden de compra o solicitud">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Descripción u observaciones
                            </label>

                            <textarea name="description"
                                      class="form-control"
                                      rows="3">{{ old('description') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('consumables.movements.index', $consumable) }}"
                               class="btn btn-outline-secondary">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Guardar movimiento
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const type = document.querySelector('[name="type"]');
    const quantity = document.getElementById('quantity');
    const label = document.getElementById('quantityLabel');
    const help = document.getElementById('quantityHelp');

    function updateQuantityLabel() {
        if (type.value === 'ajuste') {
            label.textContent = 'Existencia final';
            help.textContent = 'Escribe la cantidad total que debe quedar en inventario.';
            quantity.min = '0';
        } else {
            label.textContent = 'Cantidad';
            help.textContent = 'Indica la cantidad que ingresará o saldrá del inventario.';
            quantity.min = '0.01';
        }
    }

    type.addEventListener('change', updateQuantityLabel);
    updateQuantityLabel();
});
</script>
@endsection