@extends('layouts.app')

@section('title', 'Categorías de equipos')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Categorías de equipos</h2>
            <p class="text-muted mb-0">
                Administración de las categorías del inventario de equipos.
            </p>
        </div>

        <a href="{{ route('equipment-categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Nueva categoría
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="bi bi-tags me-2"></i>
                Listado de categorías
            </h5>
        </div>

        <div class="card-body border-bottom">
            <form action="{{ route('equipment-categories.index') }}" method="GET" id="filterForm">
                <div class="row align-items-end g-3">

                    <div class="col-md-5">
                        <label for="search" class="form-label">Buscar categoría</label>
                        <input type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Nombre o descripción..."
                            value="{{ request('search') }}"
                            autocomplete="off">
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label">Estado</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Todos los estados</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                                Activas
                            </option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                Inactivas
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <a href="{{ route('equipment-categories.index') }}"
                        class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x-circle me-1"></i>
                            Limpiar
                        </a>
                    </div>

                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Categoría</th>
                            <th>Descripción</th>
                            <th class="text-center">Equipos registrados</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="ps-3">
                                    <strong>{{ $category->name }}</strong>
                                </td>

                                <td>
                                    {{ $category->description ?: 'Sin descripción' }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-secondary">
                                        {{ $category->equipment_count }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if($category->is_active)
                                        <span class="badge bg-success">Activa</span>
                                    @else
                                        <span class="badge bg-danger">Inactiva</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('equipment-categories.edit', $category) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('equipment-categories.toggle-status', $category) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Deseas {{ $category->is_active ? 'desactivar' : 'activar' }} esta categoría?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm {{ $category->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                    title="{{ $category->is_active ? 'Desactivar' : 'Activar' }}">
                                                <i class="bi {{ $category->is_active ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No hay categorías de equipos registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($categories->hasPages())
            <div class="card-footer bg-white">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('search');
    const statusSelect = document.getElementById('status');
    const filterForm = document.getElementById('filterForm');

    let timer;

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(timer);

            timer = setTimeout(function () {
                filterForm.submit();
            }, 400);
        });
    }

    if (statusSelect) {
        statusSelect.addEventListener('change', function () {
            filterForm.submit();
        });
    }
});
</script>

@endsection