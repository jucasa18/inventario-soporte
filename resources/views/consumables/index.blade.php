@extends('layouts.app')

@section('title', 'Inventario de consumibles')

@section('content')

<div class="container-fluid">

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold mb-1">Inventario de consumibles</h2>
            <p class="text-muted mb-0">
                Consulta y controla las existencias de materiales y consumibles.
            </p>
        </div>

        @if(auth()->user()->role->slug !== 'tecnico-soporte')
            <a href="{{ route('consumables.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Registrar consumible
            </a>
        @endif
    </div>

    {{-- Mensajes --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Indicadores --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Consumibles activos</p>
                            <h3 class="fw-bold mb-0">{{ $totalConsumables }}</h3>
                        </div>
                        <div class="rounded-circle bg-primary bg-opacity-10 p-3">
                            <i class="bi bi-box-seam text-primary fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1">Existencias bajas</p>
                            <h3 class="fw-bold mb-0 text-danger">{{ $lowStockCount }}</h3>
                        </div>
                        <div class="rounded-circle bg-danger bg-opacity-10 p-3">
                            <i class="bi bi-exclamation-triangle text-danger fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    
    {{-- Filtros --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET"
                action="{{ route('consumables.index') }}"
                id="filtersForm">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label">Buscar consumible</label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Código, nombre o proveedor"
                            value="{{ request('search') }}"
                            autocomplete="off">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Categoría</label>
                        <select name="category_id"
                                id="category_id"
                                class="form-select">
                            <option value="">Todas las categorías</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(request('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Existencias</label>
                        <select name="stock_status"
                                id="stock_status"
                                class="form-select">
                            <option value="">Todas</option>
                            <option value="low"
                                @selected(request('stock_status') === 'low')>
                                Stock bajo
                            </option>
                            <option value="available"
                                @selected(request('stock_status') === 'available')>
                                Stock suficiente
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <a href="{{ route('consumables.index') }}"
                        class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Limpiar
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Tabla --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Listado de consumibles</h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Código</th>
                            <th>Consumible</th>
                            <th>Categoría</th>
                            <th>Existencias</th>
                            <th>Stock mínimo</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($consumables as $consumable)

                            <tr>
                                <td class="fw-semibold">
                                    {{ $consumable->code }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $consumable->name }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $consumable->unit }}
                                    </small>
                                </td>

                                <td>
                                    {{ $consumable->category->name ?? 'Sin categoría' }}
                                </td>

                                <td class="fw-bold">
                                    {{ number_format($consumable->stock, 2) }}
                                    {{ $consumable->unit }}
                                </td>

                                <td>
                                    {{ number_format($consumable->minimum_stock, 2) }}
                                    {{ $consumable->unit }}
                                </td>

                                <td>
                                    @if(!$consumable->is_active)
                                        <span class="badge bg-secondary">Inactivo</span>
                                    @elseif($consumable->needsRestocking())
                                        <span class="badge bg-danger">
                                            <i class="bi bi-exclamation-triangle me-1"></i>
                                            Reabastecer
                                        </span>
                                    @else
                                        <span class="badge bg-success">Disponible</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-1">

                                        <a
                                            href="{{ route('consumables.movements.index', $consumable) }}"
                                            class="btn btn-sm btn-outline-info"
                                            title="Movimientos"
                                        >
                                            <i class="bi bi-clock-history"></i>
                                        </a>

                                        <a
                                            href="{{ route('consumables.movements.create', $consumable) }}"
                                            class="btn btn-sm btn-outline-success"
                                            title="Registrar movimiento"
                                        >
                                            <i class="bi bi-arrow-left-right"></i>
                                        </a>

                                        @if(auth()->user()->role->slug !== 'tecnico-soporte')

                                            <a
                                                href="{{ route('consumables.edit', $consumable) }}"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Editar"
                                            >
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                        @endif

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        No se encontraron consumibles registrados.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if($consumables->hasPages())
            <div class="card-footer bg-white">
                {{ $consumables->links() }}
            </div>
        @endif

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('filtersForm');
    const search = document.getElementById('search');
    const category = document.getElementById('category_id');
    const stockStatus = document.getElementById('stock_status');

    let timeout = null;

    search.addEventListener('input', function () {
        clearTimeout(timeout);

        timeout = setTimeout(function () {
            form.submit();
        }, 500);
    });

    category.addEventListener('change', function () {
        form.submit();
    });

    stockStatus.addEventListener('change', function () {
        form.submit();
    });
});
</script>

@endsection