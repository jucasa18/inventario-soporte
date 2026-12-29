@extends('emails.layouts.base')

@section('title', 'Solución lista para validar')

@section('content')

    <!-- Título del correo -->
    <h2 style="margin: 0 0 20px 0;
               font-size: 23px;
               line-height: 30px;
               font-weight: bold;
               color: #172554;">
        ¡Tu ticket tiene una nueva solución!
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
        El técnico de soporte ha registrado una solución para tu solicitud.
        Ahora puedes ingresar al sistema para revisarla y confirmar si tu
        problema quedó resuelto.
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
                Información del ticket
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
                Técnico:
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

        <!-- Estado actual -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       font-weight: bold;
                       color: #374151;">
                Estado:
            </td>

            <td valign="top"
                style="padding: 12px 15px;
                       font-weight: bold;
                       color: #7c3aed;">
                {{ config('tickets.statuses')[$ticket->status] ?? $ticket->status }}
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
            <td height="25"
                style="height: 25px;
                       font-size: 1px;
                       line-height: 25px;">
                &nbsp;
            </td>
        </tr>
    </table>

    <!-- Título de la solución -->
    <h3 style="margin: 0 0 12px 0;
               font-size: 18px;
               line-height: 25px;
               font-weight: bold;
               color: #172554;">
        Solución registrada
    </h3>

    <!-- Solución registrada por el técnico -->
    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           border="0"
           bgcolor="#eff6ff"
           style="width: 100%;
                  background-color: #eff6ff;
                  table-layout: fixed;">

        <tr>
            <td width="4"
                bgcolor="#2563eb"
                style="width: 4px;
                       background-color: #2563eb;
                       font-size: 1px;">
                &nbsp;
            </td>

            <td valign="top"
                style="padding: 18px;
                       font-size: 15px;
                       line-height: 24px;
                       color: #333333;
                       word-wrap: break-word;">

                {!! nl2br(e($ticket->resolution ?? 'Sin descripción de solución.')) !!}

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
            <td height="25"
                style="height: 25px;
                       font-size: 1px;
                       line-height: 25px;">
                &nbsp;
            </td>
        </tr>
    </table>

    <!-- Indicaciones para validar la solución -->
    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           border="0"
           bgcolor="#fffbeb"
           style="width: 100%;
                  background-color: #fffbeb;
                  border: 1px solid #fde68a;">

        <tr>
            <td valign="top"
                style="padding: 18px;
                       font-size: 15px;
                       line-height: 24px;
                       color: #78350f;">

                <p style="margin: 0 0 10px 0;
                          font-size: 16px;
                          font-weight: bold;
                          color: #92400e;">
                    Importante: validación de la solución
                </p>

                <p style="margin: 0 0 12px 0;">
                    Ingresa al sistema y revisa la solución registrada
                    por el técnico.
                </p>

                <p style="margin: 0 0 10px 0;">
                    <strong style="color: #15803d;">
                        Confirmar solución:
                    </strong>
                    Si el problema quedó resuelto, el ticket se cerrará.
                </p>

                <p style="margin: 0;">
                    <strong style="color: #b91c1c;">
                        Rechazar solución:
                    </strong>
                    Si el problema continúa, puedes rechazarla
                    indicando el motivo.
                </p>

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

                            <a href="{{ route('tickets.show', $ticket) }}"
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
                                Revisar solución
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