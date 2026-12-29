@extends('emails.layouts.base')

@section('title', 'Solución rechazada')

@section('content')

    <!-- Título del correo -->
    <h2 style="margin: 0 0 20px 0;
               font-size: 23px;
               line-height: 30px;
               font-weight: bold;
               color: #172554;">
        La solución del ticket fue rechazada
    </h2>

    <!-- Saludo -->
    <p style="margin: 0 0 15px 0;
              font-size: 15px;
              line-height: 24px;">
        Hola {{ $ticket->assignedUser?->name ?? 'Técnico de soporte' }},
    </p>

    <p style="margin: 0 0 20px 0;
              font-size: 15px;
              line-height: 24px;">
        El empleado ha indicado que el problema continúa y ha rechazado
        la solución registrada.
    </p>

    <!-- Aviso de rechazo -->
    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           border="0"
           bgcolor="#fef2f2"
           style="width: 100%;
                  background-color: #fef2f2;
                  border: 1px solid #fecaca;">

        <tr>
            <td align="center"
                valign="middle"
                style="padding: 20px;">

                <p style="margin: 0 0 8px 0;
                          font-size: 20px;
                          line-height: 28px;
                          font-weight: bold;
                          color: #b91c1c;">
                    Solución no aceptada
                </p>

                <p style="margin: 0;
                          font-size: 14px;
                          line-height: 22px;
                          color: #991b1b;">
                    El ticket requiere atención adicional.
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
            <td height="25"
                style="height: 25px;
                       font-size: 1px;
                       line-height: 25px;">
                &nbsp;
            </td>
        </tr>
    </table>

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

        <!-- Empleado solicitante -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #374151;">
                Empleado:
            </td>

            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       word-wrap: break-word;">
                {{ $ticket->employee?->full_name ?? $ticket->employee?->name ?? 'No disponible' }}
            </td>
        </tr>

        <!-- Técnico responsable -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #374151;">
                Técnico responsable:
            </td>

            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       word-wrap: break-word;">
                {{ $ticket->assignedUser?->name ?? 'No disponible' }}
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

        <!-- Estado actual -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       font-weight: bold;
                       color: #374151;">
                Estado actual:
            </td>

            <td valign="top"
                style="padding: 12px 15px;
                       font-weight: bold;
                       color: #c2410c;">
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

    <!-- Título del motivo de rechazo -->
    <h3 style="margin: 0 0 12px 0;
               font-size: 18px;
               line-height: 25px;
               font-weight: bold;
               color: #172554;">
        Motivo del rechazo
    </h3>

    <!-- Motivo registrado por el empleado -->
    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           border="0"
           bgcolor="#fef2f2"
           style="width: 100%;
                  background-color: #fef2f2;
                  table-layout: fixed;">

        <tr>
            <td width="4"
                bgcolor="#dc2626"
                style="width: 4px;
                       background-color: #dc2626;
                       font-size: 1px;">
                &nbsp;
            </td>

            <td valign="top"
                style="padding: 18px;
                       font-size: 15px;
                       line-height: 24px;
                       color: #333333;
                       word-wrap: break-word;">

                {!! nl2br(e($reason)) !!}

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

    <!-- Indicaciones de seguimiento -->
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
                    Acción requerida
                </p>

                <p style="margin: 0 0 10px 0;">
                    Por favor, revisa el motivo del rechazo y continúa
                    con la atención del ticket hasta resolver el problema.
                </p>

                <p style="margin: 0;">
                    Una vez realizada la atención correspondiente,
                    registra una nueva solución para que el empleado
                    pueda validarla nuevamente.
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
                                Continuar atención del ticket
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
        Gracias por tu atención y compromiso con el servicio
        de soporte técnico.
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