<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tu ticket ha sido asignado</title>
</head>
<body>
    <h2>Tu ticket ha sido asignado</h2>

    <p>Hola {{ $ticket->employee->first_name ?? 'Usuario' }},</p>

    <p>Te informamos que tu solicitud de soporte técnico ya fue asignada a un técnico.</p>

    <hr>

    <p><strong>Folio:</strong> {{ $ticket->ticket_number }}</p>
    <p><strong>Asunto:</strong> {{ $ticket->title }}</p>
    <p><strong>Técnico asignado:</strong> {{ $ticket->assignedUser->name ?? 'No disponible' }}</p>
    <p><strong>Estado:</strong> {{ config('tickets.statuses.' . $ticket->status, $ticket->status) }}</p>

    <hr>

    <p>
        <a href="{{ $url }}">Consultar el estado de mi ticket</a>
    </p>

    <p>Este es un mensaje automático del sistema Inventario y Soporte.</p>
</body>
</html>