<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket cerrado</title>
</head>

<body style="margin: 0; padding: 20px; background-color: #f4f4f4; font-family: Arial, sans-serif; color: #333;">

    <div style="max-width: 650px; margin: 0 auto; background-color: #ffffff; border: 1px solid #ddd; border-radius: 8px; overflow: hidden;">

        <!-- Encabezado -->
        <div style="background-color: #172554; padding: 25px; text-align: center;">
            <h1 style="margin: 0; color: #ffffff; font-size: 25px;">
                RECAM LÁSER
            </h1>

            <p style="margin: 8px 0 0; color: #ffffff; font-size: 14px;">
                Sistema de Inventario y Soporte Técnico
            </p>
        </div>

        <!-- Contenido -->
        <div style="padding: 30px; line-height: 1.6;">

            <h2 style="color: #172554; margin-top: 0;">
                ¡Solución confirmada!
            </h2>

            <p>
                Hola {{ $ticket->assignedUser?->name ?? 'Técnico de soporte' }},
            </p>

            <p>
                El empleado ha confirmado que el problema quedó solucionado.
                El ticket se ha cerrado correctamente.
            </p>

            <!-- Información del ticket -->
            <div style="background-color: #f3f4f6; padding: 20px; border-radius: 6px; margin: 20px 0;">

                <h3 style="margin-top: 0; color: #172554;">
                    Información del ticket
                </h3>

                <p style="margin: 8px 0;">
                    <strong>Folio:</strong> {{ $ticket->ticket_number }}
                </p>

                <p style="margin: 8px 0;">
                    <strong>Asunto:</strong> {{ $ticket->title }}
                </p>

                <p style="margin: 8px 0;">
                    <strong>Empleado:</strong> {{ $ticket->employee?->full_name ?? 'No disponible' }}
                </p>

            </div>

            <!-- Solución confirmada -->
            <h3 style="color: #172554;">
                Solución confirmada
            </h3>

            <div style="padding: 15px; background-color: #f3f4f6; border-left: 4px solid #2563eb; border-radius: 4px; white-space: pre-line;">
                {{ $ticket->resolution ?? 'Sin descripción de solución.' }}
            </div>

            <!-- Estado final -->
            <div style="margin-top: 25px; padding: 15px; background-color: #f3f4f6; border-radius: 6px;">
                <p style="margin: 0;">
                    <strong>Estado final:</strong> Cerrado
                </p>
            </div>

            <p style="margin-top: 25px;">
                Gracias por tu trabajo y por dar seguimiento a esta solicitud.
            </p>

        </div>

        <!-- Pie -->
        <div style="background-color: #f3f4f6; padding: 18px; text-align: center; font-size: 12px; color: #777;">
            <p style="margin: 0;">
                RECAM LÁSER | Departamento de Sistemas
            </p>

            <p style="margin: 5px 0 0;">
                Este es un mensaje automático. Por favor, no respondas a este correo.
            </p>
        </div>

    </div>

</body>
</html>