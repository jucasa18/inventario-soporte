<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Confirmación de registro</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">

    <div style="max-width: 650px; margin: auto; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">

        <div style="background-color: #172554; color: white; padding: 25px; text-align: center;">
            <h2 style="margin: 0;">RECAM LÁSER</h2>
            <p style="margin-bottom: 0;">Sistema de Inventario y Soporte Técnico</p>
        </div>

        <div style="padding: 30px;">

            <h2>¡Tu ticket ha sido registrado!</h2>

            <p>Hola {{ $ticket->employee?->first_name ?? 'usuario' }},</p>

            <p>
                Hemos recibido correctamente tu solicitud de soporte técnico.
                Nuestro equipo dará seguimiento a tu reporte.
            </p>

            <div style="background-color: #f3f4f6; padding: 20px; border-radius: 6px;">

                <p><strong>Folio:</strong> {{ $ticket->ticket_number }}</p>

                <p><strong>Asunto:</strong> {{ $ticket->title }}</p>

                <p><strong>Prioridad:</strong> {{ config('tickets.priorities')[$ticket->priority] ?? $ticket->priority }}</p>

                <p><strong>Estado:</strong> {{ config('tickets.statuses')[$ticket->status] ?? $ticket->status }}</p>

                <p><strong>Fecha de registro:</strong> {{ $ticket->created_at?->format('d/m/Y H:i') }}</p>

            </div>

            <p>
                Adjuntamos el comprobante PDF de tu solicitud.
                Conserva el folio para consultar el avance de tu ticket.
            </p>

            <p style="text-align: center; margin: 30px 0;">
                <a href="{{ $url }}"
                   style="background-color: #2563eb; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px;">
                    Consultar mi ticket
                </a>
            </p>

            <p>Gracias por utilizar nuestro sistema de soporte técnico.</p>

        </div>

        <div style="background-color: #f3f4f6; padding: 15px; text-align: center; font-size: 12px; color: #666;">
            RECAM LÁSER | Departamento de Sistemas
        </div>

    </div>

</body>
</html>