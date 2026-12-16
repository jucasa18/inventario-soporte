@extends('layouts.app')

@section('title', 'Historial de correos')

@section('content')

<div class="container-fluid">

    {{-- Estadísticas de correos --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-success shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Correos enviados</h6>
                    <h2 class="text-success mb-0">
                        {{ $totalEnviados }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-danger shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Correos fallidos</h6>
                    <h2 class="text-danger mb-0">
                        {{ $totalFallidos }}
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-warning shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Correos pendientes</h6>
                    <h2 class="text-warning mb-0">
                        {{ $totalPendientes }}
                    </h2>
                </div>
            </div>
        </div>

    </div>

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Historial de correos</h2>
            <p class="text-muted mb-0">
                Registro de notificaciones enviadas por el sistema.
            </p>
        </div>
    </div>

    {{-- Filtros de búsqueda --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('emails.history') }}"
                  id="emailFiltersForm">

                <div class="row g-3">

                    {{-- Buscador --}}
                    <div class="col-md-3">
                        <label class="form-label">Buscar</label>

                        <div class="input-group">

                            <input
                                type="text"
                                name="search"
                                id="emailSearch"
                                class="form-control"
                                placeholder="Folio, destinatario o correo"
                                value="{{ request('search') }}"
                                autocomplete="off"
                            >

                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                id="clearEmailSearch"
                                title="Limpiar búsqueda">
                                &times;
                            </button>

                        </div>
                    </div>

                    {{-- Estado --}}
                    <div class="col-md-2">
                        <label class="form-label">Estado</label>

                        <select name="status" class="form-select auto-filter">
                            <option value="">Todos</option>

                            <option value="sent"
                                @selected(request('status') === 'sent')>
                                Enviado
                            </option>

                            <option value="failed"
                                @selected(request('status') === 'failed')>
                                Fallido
                            </option>

                            <option value="pending"
                                @selected(request('status') === 'pending')>
                                Pendiente
                            </option>
                        </select>
                    </div>

                    {{-- Destinatario --}}
                    <div class="col-md-2">
                        <label class="form-label">Destinatario</label>

                        <select name="recipient_type" class="form-select auto-filter">
                            <option value="">Todos</option>

                            <option value="tecnico"
                                @selected(request('recipient_type') === 'tecnico')>
                                Técnico
                            </option>

                            <option value="empleado"
                                @selected(request('recipient_type') === 'empleado')>
                                Empleado
                            </option>

                            <option value="usuario"
                                @selected(request('recipient_type') === 'usuario')>
                                Usuario
                            </option>
                        </select>
                    </div>

                    {{-- Categoría --}}
                    <div class="col-md-3">
                        <label class="form-label">Categoría</label>

                        <select name="email_category" class="form-select auto-filter">
                            <option value="">Todas</option>

                            <option value="ticket"
                                @selected(request('email_category') === 'ticket')>
                                Tickets
                            </option>

                            <option value="activation"
                                @selected(request('email_category') === 'activation')>
                                Activación de cuenta
                            </option>

                            <option value="password_reset"
                                @selected(request('email_category') === 'password_reset')>
                                Recuperación de contraseña
                            </option>
                        </select>
                    </div>

                    {{-- Limpiar filtros --}}
                    <div class="col-md-2 d-flex align-items-end">
                        <a href="{{ route('emails.history') }}"
                           class="btn btn-outline-secondary w-100">
                            <i class="bi bi-x-circle"></i>
                            Limpiar
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Tabla de notificaciones --}}
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Folio</th>
                            <th>Destinatario</th>
                            <th>Correo</th>
                            <th>Tipo</th>
                            <th>Categoría</th>
                            <th>Asunto</th>
                            <th>Estado</th>
                            <th>Fecha de envío</th>
                            <th>Error</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($emailLogs as $log)

                            <tr>

                                {{-- Folio --}}
                                <td>
                                    {{ $log->ticket?->ticket_number ?? 'Sin ticket' }}
                                </td>

                                {{-- Destinatario --}}
                                <td>
                                    {{ $log->recipient_name ?? 'No disponible' }}
                                </td>

                                {{-- Correo --}}
                                <td>
                                    {{ $log->recipient_email }}
                                </td>

                                {{-- Tipo de destinatario --}}
                                <td>
                                    @switch($log->recipient_type)

                                        @case('tecnico')
                                            Técnico
                                            @break

                                        @case('empleado')
                                            Empleado
                                            @break

                                        @case('usuario')
                                            Usuario
                                            @break

                                        @default
                                            {{ ucfirst($log->recipient_type ?? 'No disponible') }}

                                    @endswitch
                                </td>

                                {{-- Categoría --}}
                                <td>
                                    @switch($log->email_category)

                                        @case('ticket')
                                            <span class="badge bg-primary">
                                                Ticket
                                            </span>
                                            @break

                                        @case('activation')
                                            <span class="badge bg-info text-dark">
                                                Activación
                                            </span>
                                            @break

                                        @case('password_reset')
                                            <span class="badge bg-secondary">
                                                Recuperación
                                            </span>
                                            @break

                                        @default
                                            <span class="badge bg-light text-dark">
                                                {{ ucfirst($log->email_category ?? 'No disponible') }}
                                            </span>

                                    @endswitch
                                </td>

                                {{-- Asunto --}}
                                <td>
                                    {{ $log->subject }}
                                </td>

                                {{-- Estado --}}
                                <td>
                                    @if($log->status === 'sent')

                                        <span class="badge bg-success">
                                            Enviado
                                        </span>

                                    @elseif($log->status === 'failed')

                                        <span class="badge bg-danger">
                                            Fallido
                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">
                                            Pendiente
                                        </span>

                                    @endif
                                </td>

                                {{-- Fecha --}}
                                <td>
                                    {{ $log->sent_at?->format('d/m/Y H:i') ?? 'Sin enviar' }}
                                </td>

                                {{-- Error --}}
                                <td>
                                    @if($log->error_message)

                                        <span title="{{ $log->error_message }}">
                                            {{ \Illuminate\Support\Str::limit($log->error_message, 50) }}
                                        </span>

                                    @else
                                        -
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9"
                                    class="text-center text-muted py-4">
                                    No hay notificaciones registradas.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Paginación --}}
            <div class="mt-3">
                {{ $emailLogs->links() }}
            </div>

        </div>
    </div>

</div>

{{-- Búsqueda automática --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('emailFiltersForm');
    const searchInput = document.getElementById('emailSearch');
    const clearButton = document.getElementById('clearEmailSearch');

    let searchTimer;

    // Buscar automáticamente después de 500 milisegundos.
    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimer);

        searchTimer = setTimeout(function () {
            form.requestSubmit();
        }, 500);

    });

    // Limpiar el buscador.
    clearButton.addEventListener('click', function () {

        clearTimeout(searchTimer);

        searchInput.value = '';

        form.requestSubmit();

    });

    // Aplicar filtros automáticamente.
    document.querySelectorAll('.auto-filter').forEach(function (filter) {

        filter.addEventListener('change', function () {

            clearTimeout(searchTimer);

            form.requestSubmit();

        });

    });

});
</script>

@endsection