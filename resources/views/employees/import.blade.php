@extends('layouts.app')

@section('title', 'Importar empleados | Inventario y Soporte')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3>
            <i class="bi bi-file-earmark-excel"></i>
            Importar empleados
        </h3>

        <p class="text-muted mb-0">
            Registro masivo de empleados y cuentas de acceso.
        </p>
    </div>

    <a href="{{ route('employees.index') }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left"></i>
        Regresar

    </a>

</div>

{{-- Errores de importación --}}
@if ($errors->any())

    <div class="alert alert-danger">

        <h6>
            <i class="bi bi-exclamation-triangle"></i>
            No se pudo realizar la importación
        </h6>

        <ul class="mb-0"
            style="max-height: 300px; overflow-y: auto;">

            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach

        </ul>

    </div>

@endif

<div class="row">

    {{-- Formulario --}}
    <div class="col-lg-8 mb-4">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <h6 class="mb-0">
                    Archivo de empleados
                </h6>

            </div>

            <div class="card-body p-4">

                <form action="{{ route('employees.import.store') }}"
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
                               class="form-control @error('file') is-invalid @enderror"
                               accept=".xlsx"
                               required>

                        <div class="form-text">
                            Formato XLSX. Tamaño máximo: 4 MB.
                            Hasta 1000 empleados por archivo.
                        </div>

                    </div>

                    <div class="alert alert-info">

                        <i class="bi bi-shield-lock"></i>

                        No se modificarán las contraseñas existentes
                        ni se enviarán correos de activación.

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('employees.index') }}"
                           class="btn btn-outline-secondary">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="btn btn-success">

                            <i class="bi bi-upload"></i>
                            Importar empleados

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    {{-- Indicaciones --}}
    <div class="col-lg-4 mb-4">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">

                <h6 class="mb-0">
                    <i class="bi bi-info-circle"></i>
                    Indicaciones
                </h6>

            </div>

            <div class="card-body">

                <ul class="small">

                    <li>Utilizar la plantilla de empleados.</li>
                    <li>Conservar la hoja Importar.</li>
                    <li>No modificar los encabezados.</li>
                    <li>No repetir códigos de empleados.</li>
                    <li>Utilizar departamentos activos.</li>
                    <li>Conservar las contraseñas del listado.</li>

                </ul>

                <hr>

                <h6>Estados permitidos</h6>

                <table class="table table-sm small">

                    <tbody>
                        <tr>
                            <td>active</td>
                            <td>Activo</td>
                        </tr>
                        <tr>
                            <td>inactive</td>
                            <td>Inactivo</td>
                        </tr>
                    </tbody>

                </table>

                <div class="alert alert-warning small mb-0">

                    Los empleados sin correo único o contraseña
                    válida serán registrados sin cuenta de acceso.

                </div>

            </div>

        </div>

    </div>

</div>

@endsection