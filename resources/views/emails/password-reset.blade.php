<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer contraseña</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">

    <div style="max-width: 600px; margin: auto; padding: 30px;">

        <h2 style="color: #172554;">RECAM LÁSER</h2>

        <h3>Restablecimiento de contraseña</h3>

        <p>Hola, {{ $name }}:</p>

        <p>
            Hemos recibido una solicitud para restablecer la contraseña
            de tu cuenta en el sistema de Inventario y Soporte.
        </p>

        <p>
            Para crear una nueva contraseña, haz clic en el siguiente botón:
        </p>

        <p style="text-align: center; margin: 30px 0;">
            <a href="{{ $url }}"
               style="background-color: #2563eb; color: white;
                      padding: 12px 25px; text-decoration: none;
                      border-radius: 6px; display: inline-block;">
                Restablecer contraseña
            </a>
        </p>

        <p>
            Si no solicitaste este cambio, puedes ignorar este correo.
            Tu contraseña actual seguirá siendo la misma.
        </p>

        <p style="color: #777; font-size: 13px;">
            Por seguridad, no compartas este enlace con otras personas.
        </p>

        <hr>

        <p style="font-size: 12px; color: #888;">
            RECAM LÁSER<br>
            Sistema de Inventario y Soporte Técnico
        </p>

    </div>

</body>
</html>