<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solución rechazada</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">

    <h2>La solución del ticket fue rechazada</h2>

    <p>Hola {{ $ticket->assignedUser?->name ?? 'Técnico de soporte' }},</p>

    <p>
        El empleado ha indicado que el problema continúa y ha rechazado
        la solución registrada.
    </p>

    <h3>Información del ticket</h3>

    <p><strong>Folio:</strong> {{ $ticket->ticket_number }}</p>
    <p><strong>Asunto:</strong> {{ $ticket->title }}</p>
    <p><strong>Empleado:</strong> {{ $ticket->employee?->full_name ?? $ticket->employee?->name ?? 'No disponible' }}</p>

    <h3>Motivo del rechazo</h3>

    <div style="padding: 15px; background: #f8d7da; border-left: 4px solid #dc3545;">
        {{ $reason }}
    </div>

    <p>
        El ticket ha regresado al estado
        <strong>En progreso</strong>.
        Por favor, revisa el motivo y continúa con la atención.
    </p>

    <hr>

    <p style="font-size: 12px; color: #777;">
        Sistema de Inventario y Soporte Técnico.
        Este es un mensaje automático.
    </p>

</body>
</html>