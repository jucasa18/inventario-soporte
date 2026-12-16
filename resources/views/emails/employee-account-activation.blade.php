<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activación de cuenta</title>
</head>
<body style="margin:0; padding:30px 15px; background-color:#f3f4f6; font-family:Arial,Helvetica,sans-serif; color:#333333;">

    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:10px; overflow:hidden;">

        <div style="background:#17365d; padding:28px 25px; text-align:center;">
            <h1 style="margin:0; color:#ffffff; font-size:25px;">
                RECAM LÁSER
            </h1>
            <p style="margin:8px 0 0; color:#dce6f1; font-size:14px;">
                Sistema de Inventario y Soporte Técnico
            </p>
        </div>

        <div style="padding:35px 30px;">

            <h2 style="color:#17365d; font-size:22px;">
                ¡Bienvenido/a!
            </h2>

            <p style="font-size:15px; line-height:1.7;">
                Hola <strong>{{ $name }}</strong>:
            </p>

            <p style="font-size:15px; line-height:1.7;">
                Se ha creado una cuenta de acceso para ti en el
                Sistema de Inventario y Soporte Técnico de RECAM LÁSER.
            </p>

            <p style="font-size:15px; line-height:1.7;">
                Para activar tu cuenta, establece tu contraseña
                utilizando el siguiente botón:
            </p>

            <div style="text-align:center; margin:30px 0;">
                <a href="{{ $url }}"
                   style="display:inline-block; padding:15px 30px; background:#17365d; color:#ffffff; text-decoration:none; border-radius:6px; font-size:15px; font-weight:bold;">
                    Establecer mi contraseña
                </a>
            </div>

            <p style="font-size:14px; line-height:1.7; color:#555555;">
                Si el botón no funciona, copia y pega el siguiente enlace
                en tu navegador:
            </p>

            <p style="font-size:13px; line-height:1.6; word-break:break-all;">
                <a href="{{ $url }}" style="color:#17365d;">
                    {{ $url }}
                </a>
            </p>

            <p style="font-size:14px; line-height:1.7; color:#555555;">
                Si no reconoces esta solicitud, puedes ignorar este correo.
            </p>

        </div>

        <div style="background:#f3f4f6; padding:20px; text-align:center;">
            <p style="margin:0; font-size:12px; color:#777777;">
                © {{ date('Y') }} RECAM LÁSER. Todos los derechos reservados.
            </p>
            <p style="margin:6px 0 0; font-size:12px; color:#777777;">
                Correo automático. Por favor, no respondas a este mensaje.
            </p>
        </div>

    </div>

</body>
</html>