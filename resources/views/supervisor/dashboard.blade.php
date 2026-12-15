@extends('layouts.app')

@section('title', 'Panel del supervisor')

@section('content')

<div class="container-fluid">

    <h2>Panel del supervisor</h2>

    <p class="text-muted">
        Bienvenido, {{ auth()->user()->name }}.
    </p>

    <div class="card shadow-sm mt-4">
        <div class="card-body">
            <h5>Supervisión del sistema</h5>

            <p>
                Desde este panel podrás supervisar las operaciones,
                el inventario y las solicitudes de soporte técnico.
            </p>

            <span class="badge bg-primary">
                Perfil: Supervisor
            </span>
        </div>
    </div>

</div>

@endsection