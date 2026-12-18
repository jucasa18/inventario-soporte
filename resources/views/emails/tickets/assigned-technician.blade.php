<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo ticket asignado</title>
</head>

<body style="margin: 0; padding: 20px; font-family: Arial, sans-serif; color: #333; line-height: 1.6; background-color: #f9fafb;">

    <div style="max-width: 650px; margin: auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden; background-color: #ffffff;">

        <div style="background-color: #172554; color: white; padding: 25px; text-align: center;">
            <h2 style="margin: 0;">RECAM LÁSER</h2>
            <p style="margin-bottom: 0;">Sistema de Inventario y Soporte Técnico</p>
        </div>

        <div style="padding: 30px;">

            <h2 style="color: #172554;">¡Tienes un nuevo ticket asignado!</h2>

            <p>
                Hola {{ $ticket->assignedUser?->name ?? 'Técnico' }},
            </p>

            <p>
                Se te ha asignado un nuevo ticket de soporte técnico.
                Por favor, revisa los detalles y da seguimiento dentro del plazo establecido.
            </p>

            <div style="background-color: #f3f4f6; padding: 20px; border-radius: 6px;">

                <p><strong>Folio:</strong> {{ $ticket->ticket_number }}</p>

                <p><strong>Empleado solicitante:</strong> {{ $ticket->employee?->first_name ?? 'No disponible' }}</p>

                <p><strong>Categoría:</strong> {{ $ticket->category?->name ?? 'No disponible' }}</p>

                <p>
                    <strong>Prioridad:</strong>
                    {{ config('tickets.priorities')[$ticket->priority] ?? $ticket->priority }}
                </p>

                <p><strong>Descripción:</strong></p>

                <p style="white-space: pre-line;">
                    {{ $ticket->description }}
                </p>

                <p>
                    <strong>Fecha límite de atención:</strong>
                    {{ $ticket->due_at?->format('d/m/Y H:i') ?? 'No definida' }}
                </p>

            </div>

            <p>
                Para consultar toda la información y comenzar la atención,
                ingresa al siguiente enlace.
            </p>

            <p style="text-align: center; margin: 30px 0;">
                <a href="{{ $url }}"
                   style="display: inline-block; background-color: #2563eb; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px;">
                    Ver detalles del ticket
                </a>
            </p>

            <p>
                Gracias por formar parte del equipo de soporte técnico.
            </p>

        </div>

        <div style="background-color: #f3f4f6; padding: 15px; text-align: center; font-size: 12px; color: #666;">
            RECAM LÁSER | Departamento de Sistemas
        </div>

    </div>

</body>
</html>