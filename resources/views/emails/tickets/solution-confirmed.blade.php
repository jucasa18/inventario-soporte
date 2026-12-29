@extends('emails.layouts.base')

@section('title', 'Ticket cerrado')

@section('content')

    <!-- Título del correo -->
    <h2 style="margin: 0 0 20px 0;
               font-size: 23px;
               line-height: 30px;
               font-weight: bold;
               color: #172554;">
        ¡Solución confirmada!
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
        El empleado ha confirmado que el problema quedó solucionado.
        El ticket se ha cerrado correctamente.
    </p>

    <!-- Aviso de cierre satisfactorio -->
    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           border="0"
           bgcolor="#f0fdf4"
           style="width: 100%;
                  background-color: #f0fdf4;
                  border: 1px solid #bbf7d0;">

        <tr>
            <td align="center"
                valign="middle"
                style="padding: 20px;">

                <p style="margin: 0 0 8px 0;
                          font-size: 20px;
                          line-height: 28px;
                          font-weight: bold;
                          color: #15803d;">
                    Ticket cerrado exitosamente
                </p>

                <p style="margin: 0;
                          font-size: 14px;
                          line-height: 22px;
                          color: #166534;">
                    La solución fue validada por el empleado.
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

        <!-- Empleado -->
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
                {{ $ticket->employee?->full_name ?? 'No disponible' }}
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

        <!-- Fecha de cierre -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;
                       font-weight: bold;
                       color: #374151;">
                Fecha de cierre:
            </td>

            <td valign="top"
                style="padding: 12px 15px;
                       border-bottom: 1px solid #e5e7eb;">
                {{ $ticket->closed_at?->format('d/m/Y H:i') ?? 'No disponible' }}
            </td>
        </tr>

        <!-- Estado final -->
        <tr>
            <td valign="top"
                style="padding: 12px 15px;
                       font-weight: bold;
                       color: #374151;">
                Estado final:
            </td>

            <td valign="top"
                style="padding: 12px 15px;
                       font-weight: bold;
                       color: #15803d;">
                Cerrado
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
        Solución confirmada
    </h3>

    <!-- Solución registrada -->
    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           border="0"
           bgcolor="#f0fdf4"
           style="width: 100%;
                  background-color: #f0fdf4;
                  table-layout: fixed;">

        <tr>
            <td width="4"
                bgcolor="#16a34a"
                style="width: 4px;
                       background-color: #16a34a;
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

    <!-- Instrucciones -->
    <p style="margin: 0 0 20px 0;
              font-size: 15px;
              line-height: 24px;">
        Puedes consultar la información y el historial de atención
        del ticket desde el siguiente enlace.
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
                                Consultar ticket cerrado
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
        Gracias por tu trabajo y por dar seguimiento a esta solicitud.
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