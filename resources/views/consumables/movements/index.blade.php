@extends('layouts.app')

@section('title', 'Movimientos de inventario')

@section('content')

<div class="container-fluid">

    {{-- Encabezado --}}
    <div class="mb-4">
        <a href="{{ route('consumables.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i>
            Volver al inventario
        </a>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h2 class="fw-bold mb-1">Historial de movimientos</h2>
                <p class="text-muted mb-0">
                    {{ $consumable->name }} ({{ $consumable->code }})
                </p>
            </div>

            <a
                href="{{ route('consumables.movements.create', $consumable) }}"
                class="btn btn-primary"
            >
                <i class="bi bi-plus-circle me-1"></i>
                Registrar movimiento
            </a>
        </div>
    </div>

    {{-- Mensajes --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Existencias actuales --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Existencia actual</p>
                    <h3 class="fw-bold mb-0">
                        {{ number_format($consumable->stock, 2) }}
                        {{ $consumable->unit }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Stock mínimo</p>
                    <h3 class="fw-bold mb-0">
                        {{ number_format($consumable->minimum_stock, 2) }}
                        {{ $consumable->unit }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Estado del inventario</p>

                    @if($consumable->needsRestocking())
                        <h5 class="fw-bold text-danger mb-0">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            Requiere reabastecimiento
                        </h5>
                    @else
                        <h5 class="fw-bold text-success mb-0">
                            <i class="bi bi-check-circle me-1"></i>
                            Existencias suficientes
                        </h5>
                    @endif

                </div>
            </div>
        </div>

    </div>

    {{-- Tabla de movimientos --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Registro de movimientos</h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Cantidad</th>
                            <th>Existencia anterior</th>
                            <th>Existencia nueva</th>
                            <th>Usuario</th>
                            <th>Referencia</th>
                            <th>Descripción</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($movements as $movement)

                            <tr>
                                <td>
                                    {{ $movement->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    @if($movement->type === 'entrada')
                                        <span class="badge bg-success">Entrada</span>
                                    @elseif($movement->type === 'salida')
                                        <span class="badge bg-danger">Salida</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Ajuste</span>
                                    @endif
                                </td>

                                <td class="fw-semibold">
                                    {{ number_format($movement->quantity, 2) }}
                                    {{ $consumable->unit }}
                                </td>

                                <td>
                                    {{ number_format($movement->previous_stock, 2) }}
                                </td>

                                <td class="fw-semibold">
                                    {{ number_format($movement->new_stock, 2) }}
                                </td>

                                <td>
                                    {{ $movement->user->name ?? 'Usuario eliminado' }}
                                </td>

                                <td>
                                    {{ $movement->reference ?? '—' }}
                                </td>

                                <td>
                                    {{ $movement->description ?? '—' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-clock-history fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Todavía no hay movimientos registrados.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        @if($movements->hasPages())
            <div class="card-footer bg-white">
                {{ $movements->links() }}
            </div>
        @endif

    </div>

</div>

@endsection