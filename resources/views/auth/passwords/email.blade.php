<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña | RECAM LÁSER</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #172554, #2563eb);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .recovery-card {
            width: 100%;
            max-width: 450px;
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .25);
        }
    </style>
</head>
<body>

<div class="recovery-card">

    <div class="text-center mb-4">
        <h3 class="fw-bold">RECAM LÁSER</h3>
        <h5 class="mt-3">Recuperar contraseña</h5>
        <p class="text-muted">
            Ingresa tu correo electrónico para recibir un enlace de recuperación.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Correo electrónico</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                placeholder="usuario@empresa.com"
                required
                autofocus
            >
        </div>

        <button type="submit" class="btn btn-primary w-100">
            Enviar enlace de recuperación
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="{{ route('login') }}" class="text-decoration-none">
            Volver al inicio de sesión
        </a>
    </div>

</div>

</body>
</html>