@extends('layouts.app')

@section('title', 'Detalle de mantenimiento | Inventario y Soporte')

@section('content')

@php

    $isManager = in_array(auth()->user()->role?->slug, [
        'administrador',
        'supervisor'
    ]);

    $statuses = [
        'scheduled' => ['Programado', 'info'],
        'in_progress' => ['En proceso', 'warning'],
        'completed' => ['Finalizado', 'success'],
        'cancelled' => ['Cancelado', 'secondary'],
    ];

    $status = $statuses[$maintenance->status]
        ?? [$maintenance->status, 'secondary'];

@endphp

{{-- Encabezado --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>

        <h3 class="mb-1">Detalle de mantenimiento</h3>

        <p class="text-muted mb-0">

            MTO-{{ str_pad($maintenance->id, 6, '0', STR_PAD_LEFT) }}

        </p>

    </div>

    <div class="d-flex justify-content-end gap-2 flex-wrap ms-auto">

        @if($maintenance->status === 'scheduled')

            <form action="{{ route('maintenance.start', $maintenance) }}"
                  method="POST"
                  onsubmit="return confirm('¿Deseas iniciar el mantenimiento?')">

                @csrf

                <button type="submit" class="btn btn-warning">

                    <i class="bi bi-play-circle"></i>
                    Iniciar mantenimiento

                </button>

            </form>

            @if($isManager)

                <form action="{{ route('maintenance.cancel', $maintenance) }}"
                      method="POST"
                      onsubmit="return confirm('¿Deseas cancelar el mantenimiento?')">

                    @csrf

                    <button type="submit" class="btn btn-outline-danger">

                        <i class="bi bi-x-circle"></i>
                        Cancelar mantenimiento

                    </button>

                </form>

            @endif

        @endif

        @if($maintenance->status === 'in_progress')

            <a href="{{ route('maintenance.complete.create', $maintenance) }}"
               class="btn btn-success">

                <i class="bi bi-check-circle"></i>
                Finalizar mantenimiento

            </a>

        @endif

        <a href="{{ route('maintenance.index') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i>
            Regresar

        </a>

    </div>

</div>

@if($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    </div>

@endif

<div class="row g-3">

    {{-- Datos del mantenimiento --}}
    <div class="col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-white py-3">

                <h6 class="mb-0">

                    <i class="bi bi-tools"></i>
                    Información del mantenimiento

                </h6>

            </div>

            <div class="card-body">

                <table class="table table-sm align-middle mb-0">

                    <tbody>

                        <tr>

                            <th>Tipo</th>

                            <td>

                                {{ $maintenance->maintenance_type === 'preventive' ? 'Preventivo' : 'Correctivo' }}

                            </td>

                        </tr>

                        <tr>

                            <th>Técnico responsable</th>

                            <td>
                                {{ $maintenance->technician?->name ?? 'Sin técnico' }}
                            </td>

                        </tr>

                        <tr>

                            <th>Fecha programada</th>

                            <td>
                                {{ $maintenance->scheduled_date?->format('d/m/Y') ?? 'No definida' }}
                            </td>

                        </tr>

                        <tr>

                            <th>Fecha de inicio</th>

                            <td>
                                {{ $maintenance->started_at?->format('d/m/Y H:i') ?? 'Pendiente' }}
                            </td>

                        </tr>

                        <tr>

                            <th>Fecha de finalización</th>

                            <td>
                                {{ $maintenance->completed_at?->format('d/m/Y H:i') ?? 'Pendiente' }}
                            </td>

                        </tr>

                        <tr>

                            <th>Estado</th>

                            <td>

                                <span class="badge bg-{{ $status[1] }} {{ in_array($status[1], ['warning', 'info']) ? 'text-dark' : '' }}">

                                    {{ $status[0] }}

                                </span>

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- Datos del equipo --}}
    <div class="col-md-6">

        <div class="card border-0 shadow-sm h-100">

            <div class="card-header bg-white py-3">

                <h6 class="mb-0">

                    <i class="bi bi-pc-display"></i>
                    Información del equipo

                </h6>

            </div>

            <div class="card-body">

                <table class="table table-sm align-middle">

                    <tbody>

                        <tr>

                            <th>Inventario</th>

                            <td>
                                {{ $maintenance->equipment?->inventory_number ?? 'No disponible' }}
                            </td>

                        </tr>

                        <tr>

                            <th>Número de serie</th>

                            <td>
                                {{ $maintenance->equipment?->serial_number ?? 'No disponible' }}
                            </td>

                        </tr>

                        <tr>

                            <th>Categoría</th>

                            <td>
                                {{ $maintenance->equipment?->category?->name ?? 'No disponible' }}
                            </td>

                        </tr>

                        <tr>

                            <th>Marca</th>

                            <td>
                                {{ $maintenance->equipment?->brand ?? 'No disponible' }}
                            </td>

                        </tr>

                        <tr>

                            <th>Modelo</th>

                            <td>
                                {{ $maintenance->equipment?->model ?? 'No disponible' }}
                            </td>

                        </tr>

                    </tbody>

                </table>

                @if($maintenance->equipment && $isManager)

                    <a href="{{ route('equipment.show', $maintenance->equipment) }}"
                       class="btn btn-sm btn-outline-primary">

                        <i class="bi bi-eye"></i>
                        Consultar equipo

                    </a>

                @endif

            </div>

        </div>

    </div>

    {{-- Motivo --}}
    <div class="col-12">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <h6 class="mb-0">
                    Motivo del mantenimiento
                </h6>

            </div>

            <div class="card-body">

                <div style="white-space: pre-wrap;">{{ $maintenance->description ?? 'Sin descripción.' }}</div>

            </div>

        </div>

    </div>

    {{-- Resultados --}}
    @if($maintenance->status === 'completed')

        <div class="col-12">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">

                    <h6 class="mb-0">

                        <i class="bi bi-check-circle text-success"></i>
                        Resultados del mantenimiento

                    </h6>

                </div>

                <div class="card-body">

                    <h6>Trabajo realizado</h6>

                    <div style="white-space: pre-wrap;">{{ $maintenance->work_performed ?? 'Sin información registrada.' }}</div>

                    <hr>

                    <h6>Refacciones utilizadas</h6>

                    <ul>

                        @forelse($maintenance->parts_used ?? [] as $part)

                            <li>{{ $part }}</li>

                        @empty

                            <li class="text-muted">Sin refacciones registradas.</li>

                        @endforelse

                    </ul>

                    <hr>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <small class="text-muted">Costo del mantenimiento</small>

                            <h5>

                                @if($maintenance->cost !== null)

                                    ${{ number_format($maintenance->cost, 2) }}

                                @else

                                    No registrado

                                @endif

                            </h5>

                        </div>

                        <div class="col-md-6">

                            <small class="text-muted">Próximo mantenimiento</small>

                            <h5>
                                {{ $maintenance->next_maintenance_date?->format('d/m/Y') ?? 'No programado' }}
                            </h5>

                        </div>

                    </div>

                    <hr>

                    <h6>Observaciones</h6>

                    <div style="white-space: pre-wrap;">{{ $maintenance->observations ?? 'Sin observaciones.' }}</div>

                </div>

            </div>

        </div>

    @endif

</div>

@endsection