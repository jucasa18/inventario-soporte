<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo ticket asignado</title>
</head>
<body>
    <h2>Nuevo ticket asignado</h2>

    <p>Hola {{ $ticket->assignedUser->name ?? 'Técnico' }},</p>

    <p>Se te ha asignado un nuevo ticket de soporte técnico.</p>

    <hr>

    <p><strong>Folio:</strong> {{ $ticket->ticket_number }}</p>
    <p><strong>Empleado solicitante:</strong> {{ $ticket->employee->first_name ?? 'No disponible' }}</p>
    <p><strong>Categoría:</strong> {{ $ticket->category->name ?? 'No disponible' }}</p>
    <p><strong>Prioridad:</strong> {{ config('tickets.priorities.' . $ticket->priority, $ticket->priority) }}</p>
    <p><strong>Descripción:</strong></p>
    <p>{{ $ticket->description }}</p>

    <p>
        <strong>Fecha límite de atención:</strong>
        {{ $ticket->due_at?->format('d/m/Y H:i') ?? 'No definida' }}
    </p>

    <hr>

    <p>
        <a href="{{ $url }}">Ver detalles del ticket</a>
    </p>

    <p>Este es un mensaje automático del sistema Inventario y Soporte.</p>
</body>
</html>