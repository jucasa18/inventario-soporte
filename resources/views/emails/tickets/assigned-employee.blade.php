@extends('emails.layouts.base')

@section('title', 'Tu ticket ha sido asignado')

@section('content')

    <!-- Título del correo -->
    <h2 style="margin: 0 0 20px 0;
               font-size: 23px;
               line-height: 30px;
               font-weight: bold;
               color: #172554;">
        ¡Tu ticket ha sido asignado!
    </h2>

    <!-- Saludo -->
    <p style="margin: 0 0 15px 0;
              font-size: 15px;
              line-height: 24px;">
        Hola {{ $ticket->employee?->first_name ?? 'usuario' }},
    </p>

    <p style="margin: 0 0 20px 0;
              font-size: 15px;
              line-height: 24px;">
        Te informamos que tu solicitud de soporte técnico ya fue
        asignada a un técnico, quien dará seguimiento a tu reporte.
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
                Información de tu solicitud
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

        <!-- Asunto -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #374151;">
                Asunto:
            </td>

            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       word-wrap: break-word;">
                {{ $ticket->title }}
            </td>
        </tr>

        <!-- Técnico asignado -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #374151;">
                Técnico asignado:
            </td>

            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #172554;
                       word-wrap: break-word;">
                {{ $ticket->assignedUser?->name ?? 'No disponible' }}
            </td>
        </tr>

        <!-- Estado -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       font-weight: bold;
                       color: #374151;">
                Estado:
            </td>

            <td valign="top"
                style="padding: 12px 15px;">

                @php
                    $statusColor = match ($ticket->status) {
                        'open' => '#2563eb',
                        'assigned' => '#2563eb',
                        'in_progress' => '#a16207',
                        'pending' => '#c2410c',
                        'pending_confirmation' => '#7c3aed',
                        'resolved', 'closed' => '#15803d',
                        'cancelled' => '#b91c1c',
                        default => '#374151',
                    };
                @endphp

                <strong style="color: {{ $statusColor }};">
                    {{ config('tickets.statuses')[$ticket->status] ?? $ticket->status }}
                </strong>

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
        Puedes consultar el estado y seguimiento de tu solicitud
        desde el siguiente enlace.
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
                                Consultar mi ticket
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
        Gracias por utilizar nuestro sistema de soporte técnico.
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