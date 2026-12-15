<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket cerrado</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">

    <h2>¡Solución confirmada!</h2>

    <p>Hola {{ $ticket->assignedUser?->name ?? 'Técnico de soporte' }},</p>

    <p>
        El empleado ha confirmado que el problema quedó solucionado.
        El ticket se ha cerrado correctamente.
    </p>

    <h3>Información del ticket</h3>

    <p><strong>Folio:</strong> {{ $ticket->ticket_number }}</p>
    <p><strong>Asunto:</strong> {{ $ticket->title }}</p>
    <p><strong>Empleado:</strong> {{ $ticket->employee?->full_name ?? 'No disponible' }}</p>

    <h3>Solución confirmada</h3>

    <div style="padding: 15px; background: #d1e7dd; border-left: 4px solid #198754;">
        {{ $ticket->resolution ?? 'Sin descripción de solución.' }}
    </div>

    <p>
        <strong>Estado final:</strong> Cerrado
    </p>

    <hr>

    <p style="font-size: 12px; color: #777;">
        Sistema de Inventario y Soporte Técnico.
        Este es un mensaje automático.
    </p>

</body>
</html>