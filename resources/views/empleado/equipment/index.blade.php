@extends('layouts.app')

@section('title', 'Mis equipos | Inventario y Soporte')

@section('content')

<div class="mb-4">

    <h3 class="mb-1">Mis equipos</h3>

    <p class="text-muted mb-0">
        Consulta tus equipos asignados y resguardos.
    </p>

</div>

{{-- Indicadores --}}
<div class="row g-3 mb-4">

    <div class="col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <p class="text-muted mb-1">
                        Equipos asignados
                    </p>

                    <h3 class="text-success mb-0">
                        {{ $activeAssignments }}
                    </h3>

                </div>

                <i class="bi bi-pc-display fs-2 text-success"></i>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <p class="text-muted mb-1">
                        Equipos devueltos
                    </p>

                    <h3 class="text-secondary mb-0">
                        {{ $returnedAssignments }}
                    </h3>

                </div>

                <i class="bi bi-arrow-return-left fs-2 text-secondary"></i>

            </div>

        </div>

    </div>

</div>

{{-- Historial --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">

        <h6 class="mb-0">

            <i class="bi bi-clipboard-check"></i>
            Historial de resguardos

        </h6>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>

                    <th>Inventario</th>
                    <th>Equipo</th>
                    <th>Fecha de asignación</th>
                    <th>Fecha de devolución</th>
                    <th>Estado</th>
                    <th class="text-center">Resguardo</th>

                </tr>

            </thead>

            <tbody>

                @forelse($assignments as $assignment)

                    <tr>

                        <td class="fw-semibold">
                            {{ $assignment->equipment?->inventory_number ?? 'No disponible' }}
                        </td>

                        <td>

                            <div class="fw-semibold">

                                {{ $assignment->equipment?->brand }}
                                {{ $assignment->equipment?->model }}

                            </div>

                            <small class="text-muted">
                                {{ $assignment->equipment?->category?->name }}
                            </small>

                        </td>

                        <td>
                            {{ $assignment->assigned_at?->format('d/m/Y') }}
                        </td>

                        <td>
                            {{ $assignment->equipmentReturn?->returned_at?->format('d/m/Y') ?? '—' }}
                        </td>

                        <td>

                            @if($assignment->status === 'active')

                                <span class="badge bg-success">
                                    Asignado
                                </span>

                            @elseif($assignment->status === 'returned')

                                <span class="badge bg-secondary">
                                    Devuelto
                                </span>

                            @else

                                <span class="badge bg-warning text-dark">
                                    {{ $assignment->status }}
                                </span>

                            @endif

                        </td>

                        <td class="text-center">

                            <a href="{{ route('empleado.equipment.pdf', $assignment) }}"
                               class="btn btn-sm btn-outline-danger"
                               target="_blank"
                               rel="noopener">

                                <i class="bi bi-file-earmark-pdf"></i>
                                PDF

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center text-muted py-5">

                            <i class="bi bi-pc-display fs-1 d-block mb-2"></i>

                            No tienes equipos asignados ni historial
                            de resguardos.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @if($assignments->hasPages())

        <div class="card-footer bg-white">

            {{ $assignments->links() }}

        </div>

    @endif

</div>

@endsection