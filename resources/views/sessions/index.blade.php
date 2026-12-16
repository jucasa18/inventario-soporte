@extends('layouts.app')

@section('title', 'Sesiones activas')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h2 class="fw-bold mb-1">Sesiones activas</h2>
        <p class="text-muted mb-0">
            Consulta y administra las sesiones abiertas en el sistema.
        </p>  
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0">Usuarios conectados</h5>

                <span class="badge bg-primary">
                    {{ $sessions->total() }} sesiones
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Dirección IP</th>
                            <th>Dispositivo / Navegador</th>
                            <th>Última actividad</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sessions as $session)
                            <tr>
                                <td>
                                    <div class="fw-semibold">
                                        {{ $session->name }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $session->email }}
                                    </small>
                                </td>

                                <td>
                                    <span class="badge bg-secondary">
                                        {{ $session->role_name ?? 'Sin rol' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $session->ip_address ?? 'No disponible' }}
                                </td>

                                <td style="max-width: 250px;">
                                    <small class="text-muted">
                                        {{ $session->user_agent ?? 'No disponible' }}
                                    </small>
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::createFromTimestamp($session->last_activity)->format('d/m/Y H:i:s') }}
                                </td>

                                <td class="text-center">
                                    <form
                                        action="{{ route('sessions.destroy', $session->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Estás seguro de cerrar esta sesión?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            Cerrar sesión
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="bi bi-person-check fs-2 text-muted"></i>
                                    <p class="text-muted mb-0 mt-2">
                                        No hay sesiones activas registradas.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                {{ $sessions->links() }}   
            </div>

        </div>
    </div>

</div>

@endsection