@extends('layouts.app')

@section('title', 'Panel del técnico')

@section('content')

<div class="container-fluid">

    <h2>Panel del técnico de soporte</h2>

    <p class="text-muted">
        Bienvenido, {{ auth()->user()->name }}.
    </p>

    <div class="card shadow-sm mt-4">
        <div class="card-body">

            <h5>Atención de soporte técnico</h5>

            <p>
                Desde este panel podrás consultar los tickets
                asignados, atender solicitudes y registrar
                soluciones a los problemas reportados.
            </p>

            <span class="badge bg-info text-dark">
                Perfil: Técnico de soporte
            </span>

        </div>
    </div>

</div>

@endsection