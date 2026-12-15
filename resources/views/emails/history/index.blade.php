@extends('layouts.app')

@section('title', 'Historial de correos')

@section('content')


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

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Historial de correos</h2>
            <p class="text-muted mb-0">
                Registro de notificaciones enviadas por el sistema.
            </p>
        </div>
    </div>

    {{-- Filtros de búsqueda --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="{{ route('emails.history') }}">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Buscar</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Folio, destinatario o correo"
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select name="status" class="form-select">
                            <option value="">Todos</option>
                            <option value="sent" @selected(request('status') === 'sent')>
                                Enviado
                            </option>
                            <option value="failed" @selected(request('status') === 'failed')>
                                Fallido
                            </option>
                            <option value="pending" @selected(request('status') === 'pending')>
                                Pendiente
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Destinatario</label>
                        <select name="recipient_type" class="form-select">
                            <option value="">Todos</option>
                            <option value="tecnico" @selected(request('recipient_type') === 'tecnico')>
                                Técnico
                            </option>
                            <option value="empleado" @selected(request('recipient_type') === 'empleado')>
                                Empleado
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            Buscar
                        </button>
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
                            <th>Asunto</th>
                            <th>Estado</th>
                            <th>Fecha de envío</th>
                            <th>Error</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($emailLogs as $log)

                            <tr>
                                <td>
                                    {{ $log->ticket->ticket_number ?? 'Sin ticket' }}
                                </td>

                                <td>
                                    {{ $log->recipient_name ?? 'No disponible' }}
                                </td>

                                <td>{{ $log->recipient_email }}</td>

                                <td>
                                    {{ ucfirst($log->recipient_type) }}
                                </td>

                                <td>{{ $log->subject }}</td>

                                <td>
                                    @if($log->status === 'sent')
                                        <span class="badge bg-success">Enviado</span>
                                    @elseif($log->status === 'failed')
                                        <span class="badge bg-danger">Fallido</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $log->sent_at?->format('d/m/Y H:i') ?? 'Sin enviar' }}
                                </td>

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
                                <td colspan="8" class="text-center text-muted py-4">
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

@endsection