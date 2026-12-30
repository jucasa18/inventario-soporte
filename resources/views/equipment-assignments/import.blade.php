@extends('layouts.app')

@section('title', 'Importar asignaciones | Inventario y Soporte')

@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

    <div>
        <h3 class="mb-1">Importar asignaciones</h3>

        <p class="text-muted mb-0">
            Relacionar equipos con empleados mediante un archivo Excel.
        </p>
    </div>

    <a href="{{ route('equipment-assignments.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
        Regresar
    </a>

</div>

{{-- Errores --}}
@if($errors->any())

    <div class="alert alert-danger">

        <h6>
            <i class="bi bi-exclamation-triangle"></i>
            No se pudo realizar la importación
        </h6>

        <ul class="mb-0"
            style="max-height: 300px; overflow-y: auto;">

            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    </div>

@endif

<div class="row g-3">

    {{-- Formulario --}}
    <div class="col-lg-8">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <h6 class="mb-0">
                    <i class="bi bi-file-earmark-excel"></i>
                    Archivo de asignaciones
                </h6>

            </div>

            <div class="card-body p-4">

                <form action="{{ route('equipment-assignments.import.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="mb-4">

                        <label for="file" class="form-label fw-semibold">
                            Seleccionar archivo Excel
                            <span class="text-danger">*</span>
                        </label>

                        <input type="file"
                               name="file"
                               id="file"
                               accept=".xlsx"
                               class="form-control @error('file') is-invalid @enderror"
                               required>

                        <div class="form-text">
                            Formato XLSX. Máximo 4 MB y 1000 registros.
                        </div>

                    </div>

                    <div class="mb-4">

                        <label for="default_assigned_at"
                               class="form-label fw-semibold">

                            Fecha de regularización

                        </label>

                        <input type="date"
                               name="default_assigned_at"
                               id="default_assigned_at"
                               value="{{ old('default_assigned_at') }}"
                               max="{{ now()->format('Y-m-d') }}"
                               class="form-control @error('default_assigned_at') is-invalid @enderror">

                        <div class="form-text">

                            Opcional. Se utilizará únicamente en las
                            asignaciones cuya fecha de entrega original
                            no esté disponible en el Excel.

                        </div>

                    </div>

                    <div class="alert alert-warning">

                        <i class="bi bi-exclamation-triangle"></i>

                        Solo se importarán las relaciones confirmadas.
                        Si existe algún error de validación,
                        se cancelará toda la importación.

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('equipment-assignments.index') }}"
                           class="btn btn-outline-secondary">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="btn btn-success">

                            <i class="bi bi-upload"></i>
                            Importar asignaciones

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    {{-- Indicaciones --}}
    <div class="col-lg-4">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <h6 class="mb-0">
                    <i class="bi bi-info-circle"></i>
                    Indicaciones
                </h6>

            </div>

            <div class="card-body">

                <ul class="small">

                    <li>Utilizar la plantilla de relaciones.</li>
                    <li>Conservar la hoja Relacion.</li>
                    <li>No modificar los encabezados.</li>
                    <li>Verificar el número de inventario.</li>
                    <li>Verificar el código del empleado.</li>
                    <li>Confirmar las relaciones correctas.</li>

                </ul>

                <hr>

                <h6>Estados de confirmación</h6>

                <table class="table table-sm small">

                    <tbody>

                        <tr>
                            <td>
                                <span class="badge bg-success">
                                    Confirmada
                                </span>
                            </td>
                            <td>Se importa</td>
                        </tr>

                        <tr>
                            <td>
                                <span class="badge bg-warning text-dark">
                                    Pendiente
                                </span>
                            </td>
                            <td>Se omite</td>
                        </tr>

                        <tr>
                            <td>
                                <span class="badge bg-secondary">
                                    Descartada
                                </span>
                            </td>
                            <td>Se omite</td>
                        </tr>

                    </tbody>

                </table>

                <div class="alert alert-info small mb-0">

                    Los equipos importados cambiarán automáticamente
                    al estado Asignado y se generará su folio de resguardo.

                </div>

            </div>

        </div>

    </div>

</div>

@endsection