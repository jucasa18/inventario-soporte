@extends('layouts.app')

@section('title', 'Importar equipos | Inventario y Soporte')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3>
            <i class="bi bi-file-earmark-excel"></i>
            Importar equipos
        </h3>

        <p class="text-muted mb-0">
            Registro masivo de equipos mediante un archivo Excel.
        </p>
    </div>

    <a href="{{ route('equipment.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Regresar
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

    <div class="col-lg-8 mb-4">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3">
                <h6 class="mb-0">
                    Archivo de inventario
                </h6>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('equipment.import.store') }}"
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
                            Hasta 1000 equipos por archivo.
                        </div>

                    </div>

                    <div class="alert alert-warning">

                        <i class="bi bi-info-circle"></i>

                        Verifica que los datos sean correctos.
                        Si se detecta algún error, no se registrará
                        ningún equipo del archivo.

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('equipment.index') }}"
                           class="btn btn-outline-secondary">
                            Cancelar
                        </a>

                        <button type="submit"
                                class="btn btn-success">
                            <i class="bi bi-upload"></i>
                            Importar equipos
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
                    <li>Utilizar la plantilla de inventario.</li>
                    <li>Conservar la hoja Importar.</li>
                    <li>No modificar los encabezados.</li>
                    <li>No repetir números de inventario.</li>
                    <li>Utilizar categorías activas.</li>
                    <li>Completar los campos obligatorios.</li>
                </ul>

                <hr>

                <h6>Condición física</h6>

                <table class="table table-sm small">
                    <tbody>
                        <tr><td>new</td><td>Nuevo</td></tr>
                        <tr><td>good</td><td>Bueno</td></tr>
                        <tr><td>regular</td><td>Regular</td></tr>
                        <tr><td>damaged</td><td>Dañado</td></tr>
                    </tbody>
                </table>

                <h6>Estados permitidos</h6>

                <table class="table table-sm small mb-0">
                    <tbody>
                        <tr><td>available</td><td>Disponible</td></tr>
                        <tr><td>maintenance</td><td>Mantenimiento</td></tr>
                        <tr><td>unavailable</td><td>No disponible</td></tr>
                        <tr><td>retired</td><td>Retirado</td></tr>
                    </tbody>
                </table>

            </div>

        </div>

    </div>

</div>

@endsection