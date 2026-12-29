@extends('emails.layouts.base')

@section('title', 'Nuevo ticket asignado')

@section('content')

    <!-- Título del correo -->
    <h2 style="margin: 0 0 20px 0;
               font-size: 23px;
               line-height: 30px;
               font-weight: bold;
               color: #172554;">
        ¡Tienes un nuevo ticket asignado!
    </h2>

    <!-- Saludo -->
    <p style="margin: 0 0 15px 0;
              font-size: 15px;
              line-height: 24px;">
        Hola {{ $ticket->assignedUser?->name ?? 'Técnico' }},
    </p>

    <p style="margin: 0 0 20px 0;
              font-size: 15px;
              line-height: 24px;">
        Se te ha asignado un nuevo ticket de soporte técnico.
        Por favor, revisa los detalles y da seguimiento dentro
        del plazo establecido.
    </p>

    <!-- Información del ticket -->
    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           border="0"
           bgcolor="#f3f4f6"
           style="width: 100%;
                  background-color: #f3f4f6;
                  border: 1px solid #e5e7eb;
                  table-layout: fixed;">

        <!-- Encabezado de información -->
        <tr>
            <td colspan="2"
                bgcolor="#e5e7eb"
                style="padding: 12px 15px;
                       font-size: 15px;
                       font-weight: bold;
                       color: #172554;">
                Información del ticket asignado
            </td>
        </tr>

        <!-- Folio -->
        <tr>
            <td width="38%"
                valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #374151;">
                Folio:
            </td>

            <td width="62%"
                valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #172554;
                       word-wrap: break-word;">
                {{ $ticket->ticket_number }}
            </td>
        </tr>

        <!-- Empleado solicitante -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #374151;">
                Empleado solicitante:
            </td>

            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       word-wrap: break-word;">
                {{ $ticket->employee?->full_name ?? 'No disponible' }}
            </td>
        </tr>

        <!-- Categoría -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #374151;">
                Categoría:
            </td>

            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;">
                {{ $ticket->category?->name ?? 'No disponible' }}
            </td>
        </tr>

        <!-- Prioridad -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #374151;">
                Prioridad:
            </td>

            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;">

                @php
                    $priorityColor = match ($ticket->priority) {
                        'low' => '#15803d',
                        'medium' => '#a16207',
                        'high' => '#c2410c',
                        'critical' => '#b91c1c',
                        default => '#374151',
                    };
                @endphp

                <strong style="color: {{ $priorityColor }};">
                    {{ config('tickets.priorities')[$ticket->priority] ?? $ticket->priority }}
                </strong>

            </td>
        </tr>

        <!-- Fecha límite -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #374151;">
                Fecha límite de atención:
            </td>

            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #b91c1c;">
                {{ $ticket->due_at?->format('d/m/Y H:i') ?? 'No definida' }}
            </td>
        </tr>

        <!-- Encabezado de descripción -->
        <tr>
            <td colspan="2"
                valign="top"
                style="padding: 15px 15px 5px 15px;
                       font-weight: bold;
                       color: #374151;">
                Descripción de la solicitud:
            </td>
        </tr>

        <!-- Descripción del ticket -->
        <tr>
            <td colspan="2"
                valign="top"
                style="padding: 5px 15px 20px 15px;
                       font-size: 15px;
                       line-height: 24px;
                       color: #333333;
                       word-wrap: break-word;">
                {!! nl2br(e($ticket->description)) !!}
            </td>
        </tr>

    </table>

    <!-- Espacio entre secciones -->
    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           border="0">
        <tr>
            <td height="20"
                style="height: 20px;
                       font-size: 1px;
                       line-height: 20px;">
                &nbsp;
            </td>
        </tr>
    </table>

    <!-- Instrucciones -->
    <p style="margin: 0 0 20px 0;
              font-size: 15px;
              line-height: 24px;">
        Para consultar toda la información y comenzar la atención,
        ingresa al siguiente enlace.
    </p>

    <!-- Botón compatible con Outlook -->
    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           border="0">

        <tr>
            <td align="center"
                style="padding: 10px 0 25px 0;">

                <table role="presentation"
                       align="center"
                       cellpadding="0"
                       cellspacing="0"
                       border="0">

                    <tr>
                        <td align="center"
                            valign="middle"
                            bgcolor="#2563eb"
                            style="background-color: #2563eb;
                                   mso-padding-alt: 14px 28px;">

                            <a href="{{ $url }}"
                               target="_blank"
                               style="display: inline-block;
                                      padding: 14px 28px;
                                      mso-padding-alt: 0;
                                      font-family: Arial, Helvetica, sans-serif;
                                      font-size: 15px;
                                      line-height: 20px;
                                      font-weight: bold;
                                      color: #ffffff;
                                      text-decoration: none;">
                                Ver detalles del ticket
                            </a>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>

    </table>

    <!-- Despedida -->
    <p style="margin: 0;
              font-size: 15px;
              line-height: 24px;">
        Gracias por formar parte del equipo de soporte técnico.
    </p>

    <p style="margin: 15px 0 0 0;
              font-size: 15px;
              line-height: 24px;
              font-weight: bold;
              color: #172554;">
        Departamento de Sistemas<br>
        RECAM LÁSER
    </p>

@endsection