<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solución lista para validar</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">

    <h2>Tu ticket tiene una nueva solución</h2>

    <p>Hola {{ $ticket->employee?->first_name ?? 'Usuario' }},</p>

    <p>
        El técnico de soporte ha registrado una solución para tu solicitud.
        Ahora puedes ingresar al sistema para revisarla y confirmar si tu
        problema quedó resuelto.
    </p>

    <h3>Información del ticket</h3>

    <p><strong>Folio:</strong> {{ $ticket->ticket_number }}</p>
    <p><strong>Asunto:</strong> {{ $ticket->title }}</p>
    <p><strong>Técnico:</strong> {{ $ticket->assignedUser?->name ?? 'No disponible' }}</p>

    <h3>Solución registrada</h3>

    <div style="padding: 15px; background: #d1e7dd; border-left: 4px solid #198754;">
        {{ $ticket->resolution ?? 'Sin descripción de solución.' }}
    </div>

    <p>
        <strong>Importante:</strong> Ingresa al sistema y revisa la solución.
        Si el problema continúa, puedes rechazarla indicando el motivo.
    </p>

    <p>
        Si confirmas que el problema quedó resuelto, el ticket se cerrará.
    </p>

    <hr>

    <p style="font-size: 12px; color: #777;">
        Sistema de Inventario y Soporte Técnico.
        Este es un mensaje automático.
    </p>

</body>
</html>