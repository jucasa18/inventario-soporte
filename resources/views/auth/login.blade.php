<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | Inventario y Soporte</title>

    <!-- Bootstrap 5 -->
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

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        .login-icon {
            width: 75px;
            height: 75px;
            background: #dbeafe;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: 0 auto 20px;
        }

        .btn-login {
            background: #2563eb;
            border: none;
            padding: 12px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="text-center">

            <div class="login-icon">
                &#128187;
            </div>

            <h4 class="fw-bold">Inventario y Soporte</h4>

            <p class="text-muted">
                Ingresa tus credenciales para continuar
            </p>

        </div>

        <!-- Mensaje de cierre de sesión -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Formulario de acceso -->
        <form method="POST" action="{{ route('login.process') }}">

            @csrf

            <div class="mb-3">

                <label for="email" class="form-label">
                    Correo electrónico
                </label>

                <input
                    type="email"
                    class="form-control @error('email') is-invalid @enderror"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="usuario@empresa.com"
                    autocomplete="username"
                    required
                    autofocus
                >

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label for="password" class="form-label">
                    Contraseña
                </label>

                <input
                    type="password"
                    class="form-control @error('password') is-invalid @enderror"
                    id="password"
                    name="password"
                    placeholder="Ingresa tu contraseña"
                    autocomplete="current-password"
                    required
                >

                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>


            <div class="text-end mb-3">
                <a href="{{ route('password.request') }}" class="text-decoration-none">
                    ¿Olvidaste tu contraseña?
                </a>
            </div>

            <div class="form-check mb-4">

                <input
                    class="form-check-input"
                    type="checkbox"
                    name="remember"
                    id="remember"
                    value="1"
                >

                <label class="form-check-label" for="remember">
                    Mantener mi sesión iniciada
                </label>

            </div>

            <button type="submit" class="btn btn-primary btn-login w-100">
                Iniciar sesión
            </button>

        </form>

        <hr>

        <p class="text-center text-muted small mb-0">
            Sistema de gestión de inventario y soporte técnico
        </p>

    </div>

</body>
</html>