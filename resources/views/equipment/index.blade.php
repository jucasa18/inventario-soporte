@extends('layouts.app')

@section('title', 'Inventario de equipos')

@section('content')

<div class="container-fluid">

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-pc-display-horizontal me-2"></i>
                Inventario de equipos
            </h2>
            <p class="text-muted mb-0">
                Administración y control de equipos de RECAM LÁSER.
            </p>
        </div>

        <a href="{{ route('equipment.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Registrar equipo
        </a>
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

        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Equipos registrados</div>
                    <div class="stat-number text-primary">
                        {{ $totalEquipment }}
                    </div>
                    <i class="bi bi-pc-display text-primary fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Disponibles</div>
                    <div class="stat-number text-success">
                        {{ $availableEquipment }}
                    </div>
                    <i class="bi bi-check-circle text-success fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Asignados</div>
                    <div class="stat-number text-info">
                        {{ $assignedEquipment }}
                    </div>
                    <i class="bi bi-person-check text-info fs-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-muted small">En mantenimiento</div>
                    <div class="stat-number text-warning">
                        {{ $maintenanceEquipment }}
                    </div>
                    <i class="bi bi-tools text-warning fs-3"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Filtros --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('equipment.index') }}"
                  id="filtersForm">

                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label class="form-label">Buscar equipo</label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Número de inventario, serie, marca o modelo..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Categoría</label>
                        <select name="category_id" class="form-select">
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
                        <label class="form-label">Estado</label>
                        <select name="status" class="form-select">
                            <option value="">Todos los estados</option>
                            <option value="available" @selected(request('status') === 'available')>
                                Disponible
                            </option>
                            <option value="assigned" @selected(request('status') === 'assigned')>
                                Asignado
                            </option>
                            <option value="maintenance" @selected(request('status') === 'maintenance')>
                                En mantenimiento
                            </option>
                            <option value="unavailable" @selected(request('status') === 'unavailable')>
                                No disponible
                            </option>
                            <option value="retired" @selected(request('status') === 'retired')>
                                Baja
                            </option>
                        </select>
                    </div>

                    <div class="col-md-1">
                        <a href="{{ route('equipment.index') }}"
                           class="btn btn-outline-secondary w-100"
                           title="Limpiar filtros">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Tabla --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-list-ul me-2"></i>
                Equipos registrados
            </h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Número de inventario</th>
                            <th>Equipo</th>
                            <th>Marca / Modelo</th>
                            <th>Categoría</th>
                            <th>Ubicación</th>
                            <th>Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($equipment as $item)

                            <tr>

                                <td class="fw-bold">
                                    {{ $item->inventory_number }}

                                    @if($item->serial_number)
                                        <div class="text-muted small">
                                            S/N: {{ $item->serial_number }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    {{ $item->equipment_type }}
                                </td>

                                <td>
                                    {{ $item->brand ?? 'Sin marca' }}
                                    <div class="text-muted small">
                                        {{ $item->model ?? 'Sin modelo' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $item->category?->name ?? 'Sin categoría' }}
                                </td>

                                <td>
                                    {{ $item->location ?? 'No especificada' }}
                                </td>

                                <td>
                                    @php
                                        $statusClasses = [
                                            'available' => 'success',
                                            'assigned' => 'info',
                                            'maintenance' => 'warning',
                                            'unavailable' => 'secondary',
                                            'retired' => 'danger',
                                        ];

                                        $statusLabels = [
                                            'available' => 'Disponible',
                                            'assigned' => 'Asignado',
                                            'maintenance' => 'En mantenimiento',
                                            'unavailable' => 'No disponible',
                                            'retired' => 'Baja',
                                        ];
                                    @endphp

                                    <span class="badge bg-{{ $statusClasses[$item->status] ?? 'secondary' }}">
                                        {{ $statusLabels[$item->status] ?? $item->status }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('equipment.show', $item) }}"
                                           class="btn btn-sm btn-outline-info"
                                           title="Consultar">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('equipment.edit', $item) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('equipment.destroy', $item) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Estás seguro de eliminar este equipo?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-inbox fs-1 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        No hay equipos registrados.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if($equipment->hasPages())
            <div class="card-footer bg-white">
                {{ $equipment->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('filtersForm');
    const search = document.getElementById('search');
    const selects = form.querySelectorAll('select');

    let timeout = null;

    search.addEventListener('input', function () {
        clearTimeout(timeout);

        timeout = setTimeout(function () {
            form.submit();
        }, 500);
    });

    selects.forEach(function (select) {
        select.addEventListener('change', function () {
            form.submit();
        });
    });

});
</script>
@endpush