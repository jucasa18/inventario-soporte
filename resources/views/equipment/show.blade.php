@extends('layouts.app')

@section('title', 'Detalle del equipo')

@section('content')
<div class="container-fluid">

    {{-- Encabezado --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Detalle del equipo</h1>
            <p class="text-muted mb-0">
                Información y seguimiento del equipo registrado.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('equipment.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Volver
            </a>

            <a href="{{ route('equipment.edit', $equipment) }}" class="btn btn-primary">
                <i class="bi bi-pencil"></i> Editar equipo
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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @php
        $conditionLabels = [
            'new' => 'Nuevo',
            'good' => 'Bueno',
            'regular' => 'Regular',
            'damaged' => 'Dañado',
        ];

        $statusLabels = [
            'available' => 'Disponible',
            'assigned' => 'Asignado',
            'maintenance' => 'En mantenimiento',
            'unavailable' => 'No disponible',
            'retired' => 'Baja',
        ];

        $statusColors = [
            'available' => 'success',
            'assigned' => 'primary',
            'maintenance' => 'warning',
            'unavailable' => 'secondary',
            'retired' => 'dark',
        ];
    @endphp

    <div class="row g-4">

        {{-- Información general --}}
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-pc-display me-2"></i>
                        Información general
                    </h5>
                </div>

                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th width="40%">Número de inventario</th>
                            <td><strong>{{ $equipment->inventory_number }}</strong></td>
                        </tr>
                        <tr>
                            <th>Número de serie</th>
                            <td>{{ $equipment->serial_number ?: 'No registrado' }}</td>
                        </tr>
                        <tr>
                            <th>Categoría</th>
                            <td>{{ $equipment->category?->name ?? 'Sin categoría' }}</td>
                        </tr>
                        <tr>
                            <th>Tipo de equipo</th>
                            <td>{{ $equipment->equipment_type }}</td>
                        </tr>
                        <tr>
                            <th>Marca</th>
                            <td>{{ $equipment->brand ?: 'No especificada' }}</td>
                        </tr>
                        <tr>
                            <th>Modelo</th>
                            <td>{{ $equipment->model ?: 'No especificado' }}</td>
                        </tr>
                        <tr>
                            <th>Condición física</th>
                            <td>
                                {{ $conditionLabels[$equipment->physical_condition] ?? $equipment->physical_condition }}
                            </td>
                        </tr>
                        <tr>
                            <th>Estado operativo</th>
                            <td>
                                <span class="badge bg-{{ $statusColors[$equipment->status] ?? 'secondary' }}">
                                    {{ $statusLabels[$equipment->status] ?? $equipment->status }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Ubicación</th>
                            <td>{{ $equipment->location ?: 'No especificada' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Características técnicas --}}
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-cpu me-2"></i>
                        Características técnicas
                    </h5>
                </div>

                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th width="40%">Procesador</th>
                            <td>{{ $equipment->processor ?: 'No especificado' }}</td>
                        </tr>
                        <tr>
                            <th>Memoria RAM</th>
                            <td>{{ $equipment->ram ?: 'No especificada' }}</td>
                        </tr>
                        <tr>
                            <th>Almacenamiento</th>
                            <td>{{ $equipment->storage ?: 'No especificado' }}</td>
                        </tr>
                        <tr>
                            <th>Sistema operativo</th>
                            <td>{{ $equipment->operating_system ?: 'No especificado' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Información de adquisición --}}
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-receipt me-2"></i>
                        Información de adquisición
                    </h5>
                </div>

                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th width="40%">Fecha de compra</th>
                            <td>{{ $equipment->purchase_date?->format('d/m/Y') ?? 'No registrada' }}</td>
                        </tr>
                        <tr>
                            <th>Vencimiento de garantía</th>
                            <td>{{ $equipment->warranty_expiration?->format('d/m/Y') ?? 'No registrado' }}</td>
                        </tr>
                        <tr>
                            <th>Proveedor</th>
                            <td>{{ $equipment->supplier ?: 'No especificado' }}</td>
                        </tr>
                        <tr>
                            <th>Precio de compra</th>
                            <td>
                                {{ $equipment->purchase_price !== null
                                    ? '$' . number_format((float) $equipment->purchase_price, 2)
                                    : 'No registrado' }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        {{-- Descripción y observaciones --}}
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-card-text me-2"></i>
                        Descripción y observaciones
                    </h5>
                </div>

                <div class="card-body">
                    <h6>Descripción</h6>
                    <p class="text-muted">
                        {{ $equipment->description ?: 'Sin descripción registrada.' }}
                    </p>

                    <hr>

                    <h6>Observaciones</h6>
                    <p class="text-muted mb-0">
                        {{ $equipment->observations ?: 'Sin observaciones registradas.' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Historial de asignaciones --}}
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-person-badge me-2"></i>
                        Historial de asignaciones y devoluciones
                    </h5>
                </div>

                <div class="card-body">
                    @if($equipment->assignments->isEmpty())
                        <div class="alert alert-info mb-0">
                            Este equipo todavía no tiene asignaciones registradas.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Número de resguardo</th>
                                        <th>Empleado</th>
                                        <th>Fecha de asignación</th>
                                        <th>Estado</th>
                                        <th>Fecha de devolución</th>
                                        <th>Condición de devolución</th>
                                        <th>Entregado por</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($equipment->assignments as $assignment)
                                        <tr>
                                            <td>
                                                {{ $assignment->assignment_number }}
                                            </td>

                                            <td>
                                                {{ $assignment->employee?->full_name ?? 'Empleado no disponible' }}
                                            </td>

                                            <td>
                                                {{ $assignment->assigned_at?->format('d/m/Y H:i') ?? 'No registrada' }}
                                            </td>

                                            <td>
                                                @if($assignment->status === 'active')
                                                    <span class="badge bg-success">Activa</span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        {{ ucfirst($assignment->status) }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                {{ $assignment->equipmentReturn?->returned_at?->format('d/m/Y H:i') ?? 'Pendiente' }}
                                            </td>

                                            <td>
                                                @if($assignment->equipmentReturn)
                                                    {{ $conditionLabels[$assignment->equipmentReturn->physical_condition]
                                                        ?? $assignment->equipmentReturn->physical_condition }}
                                                @else
                                                    -
                                                @endif
                                            </td>

                                            <td>
                                                {{ $assignment->assignedBy?->name ?? 'No disponible' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@endsection