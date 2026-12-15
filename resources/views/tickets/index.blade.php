@extends('layouts.app')

@section('title', 'Tickets de soporte')

@section('content')

<div class="container-fluid">

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Tickets de soporte</h2>
            <p class="text-muted mb-0">
                Administración y seguimiento de solicitudes.
            </p>
        </div>

        <a href="{{ route('tickets.create') }}" class="btn btn-primary">
            + Nuevo ticket
        </a>
    </div>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Buscador y filtros --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('tickets.index') }}" method="GET" id="ticketSearchForm">
                <div class="row g-3 align-items-end">

                    <div class="col-md-5">
                        <label for="search" class="form-label fw-semibold">
                            Buscar ticket
                        </label>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Folio, asunto, descripción o empleado..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label fw-semibold">
                            Estado
                        </label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Todos los estados</option>
                            @foreach(config('tickets.statuses') as $key => $label)
                                <option value="{{ $key }}"
                                    {{ request('status') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="priority" class="form-label fw-semibold">
                            Prioridad
                        </label>
                        <select name="priority" id="priority" class="form-select">
                            <option value="">Todas</option>
                            @foreach(config('tickets.priorities') as $key => $label)
                                <option value="{{ $key }}"
                                    {{ request('priority') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                       <a href="{{ route('tickets.index') }}"
                        class="btn btn-outline-secondary"
                        title="Limpiar filtros">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Tabla de tickets --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Folio</th>
                            <th>Asunto</th>
                            <th>Empleado</th>
                            <th>Categoría</th>
                            <th>Prioridad</th>
                            <th>Asignado a</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($tickets as $ticket)

                            <tr>
                                <td class="fw-bold">
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                    class="text-decoration-none">
                                        {{ $ticket->ticket_number }}
                                    </a>
                                </td>

                                <td>
                                    {{ $ticket->title }}
                                </td>

                                <td>
                                    @if($ticket->employee)
                                        {{ $ticket->employee->first_name }}
                                        {{ $ticket->employee->last_name }}
                                    @else
                                        <span class="text-muted">No registrado</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $ticket->category?->name ?? 'Sin categoría' }}
                                </td>

                                <td>
                                    @php
                                        $priorityColors = [
                                            'low' => 'secondary',
                                            'medium' => 'info',
                                            'high' => 'warning',
                                            'critical' => 'danger',
                                        ];
                                    @endphp

                                    <span class="badge bg-{{ $priorityColors[$ticket->priority] ?? 'secondary' }}">
                                        {{ config('tickets.priorities.'.$ticket->priority, $ticket->priority) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $ticket->assignedUser?->name ?? 'Sin asignar' }}
                                </td>

                                <td>
                                    @php
                                        $statusColors = [
                                            'open' => 'primary',
                                            'assigned' => 'info',
                                            'in_progress' => 'warning',
                                            'pending' => 'secondary',
                                            'resolved' => 'success',
                                            'closed' => 'dark',
                                            'cancelled' => 'danger',
                                        ];
                                    @endphp

                                    <span class="badge bg-{{ $statusColors[$ticket->status] ?? 'secondary' }}">
                                        {{ config('tickets.statuses.'.$ticket->status, $ticket->status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $ticket->created_at?->format('d/m/Y H:i') }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    No hay tickets registrados.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Paginación --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $tickets->links() }}
            </div>

        </div>
    </div>

</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('ticketSearchForm');
    const search = document.getElementById('search');
    const status = document.getElementById('status');
    const priority = document.getElementById('priority');

    let timeout = null;

    function submitSearch() {
        clearTimeout(timeout);

        timeout = setTimeout(function () {
            form.submit();
        }, 500);
    }

    search.addEventListener('input', submitSearch);
    status.addEventListener('change', function () {
        form.submit();
    });
    priority.addEventListener('change', function () {
        form.submit();
    });

});
</script>

@endsection