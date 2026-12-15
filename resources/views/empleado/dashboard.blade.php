@extends('layouts.app')

@section('title', 'Panel del empleado')

@section('content')

<div class="container-fluid">

    <h2>Panel del empleado</h2>

    <p class="text-muted">
        Bienvenido, {{ auth()->user()->name }}.
    </p>

    <div class="row g-4 mt-2">

        {{-- Registrar un nuevo ticket --}}
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">

                    <h5>
                        <i class="bi bi-plus-circle text-primary me-2"></i>
                        Crear ticket
                    </h5>

                    <p class="text-muted">
                        Registra una nueva solicitud de soporte técnico.
                        Describe el problema para que el equipo de TI
                        pueda atenderlo.
                    </p>

                    <a href="{{ route('tickets.create') }}"
                       class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Nueva solicitud
                    </a>

                </div>
            </div>
        </div>

        {{-- Consultar tickets --}}
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">

                    <h5>
                        <i class="bi bi-list-check text-success me-2"></i>
                        Mis tickets
                    </h5>

                    <p class="text-muted">
                        Consulta tus solicitudes, revisa sus estados
                        y da seguimiento a la atención del equipo de TI.
                    </p>

                    <a href="{{ route('tickets.index') }}"
                       class="btn btn-success">
                        <i class="bi bi-eye me-1"></i>
                        Consultar mis tickets
                    </a>

                </div>
            </div>
        </div>

    </div>

    <div class="mt-4">
        <span class="badge bg-success">
            Perfil: Empleado
        </span>
    </div>

</div>

@endsection