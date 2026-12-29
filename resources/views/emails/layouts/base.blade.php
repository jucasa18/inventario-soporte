<!DOCTYPE html>
<html lang="es"
      xmlns="http://www.w3.org/1999/xhtml"
      xmlns:o="urn:schemas-microsoft-com:office:office">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">

    <title>@yield('title', 'RECAM LÁSER | Soporte Técnico')</title>

    <!-- Configuración para Outlook -->
    <!--[if mso]>
    <xml>
        <o:OfficeDocumentSettings>
            <o:AllowPNG/>
            <o:PixelsPerInch>96</o:PixelsPerInch>
        </o:OfficeDocumentSettings>
    </xml>

    <style type="text/css">
        body, table, td, p, a, h1, h2, h3 {
            font-family: Arial, sans-serif !important;
        }

        table {
            border-collapse: collapse;
        }
    </style>
    <![endif]-->

    <style type="text/css">
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            background-color: #f3f4f6;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table {
            border-collapse: collapse;
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        td {
            font-family: Arial, Helvetica, sans-serif;
        }

        img {
            border: 0;
            outline: none;
            text-decoration: none;
            -ms-interpolation-mode: bicubic;
        }

        a {
            color: #2563eb;
        }

        @media only screen and (max-width: 680px) {
            .email-container {
                width: 100% !important;
            }

            .email-content {
                padding: 20px !important;
            }

            .email-header {
                padding: 20px 10px !important;
            }
        }
    </style>
</head>

<body bgcolor="#f3f4f6"
      style="margin: 0;
             padding: 0;
             background-color: #f3f4f6;
             font-family: Arial, Helvetica, sans-serif;
             color: #333333;">

    <!-- Contenedor exterior -->
    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           border="0"
           bgcolor="#f3f4f6"
           style="width: 100%; background-color: #f3f4f6;">

        <tr>
            <td align="center"
                valign="top"
                style="padding: 25px 10px;">

                <!--[if mso]>
                <table role="presentation"
                       width="650"
                       align="center"
                       cellpadding="0"
                       cellspacing="0"
                       border="0">
                    <tr>
                        <td>
                <![endif]-->

                <!-- Contenedor principal -->
                <table role="presentation"
                       class="email-container"
                       width="100%"
                       align="center"
                       cellpadding="0"
                       cellspacing="0"
                       border="0"
                       bgcolor="#ffffff"
                       style="width: 100%;
                              max-width: 650px;
                              background-color: #ffffff;
                              border: 1px solid #dddddd;">

                    <!-- Encabezado corporativo -->
                    <tr>
                        <td class="email-header"
                            align="center"
                            bgcolor="#172554"
                            style="background-color: #172554;
                                   padding: 25px 20px;
                                   color: #ffffff;">

                            <h1 style="margin: 0;
                                       padding: 0;
                                       font-family: Arial, Helvetica, sans-serif;
                                       font-size: 26px;
                                       line-height: 34px;
                                       font-weight: bold;
                                       color: #ffffff;">
                                RECAM LÁSER
                            </h1>

                            <p style="margin: 8px 0 0 0;
                                      padding: 0;
                                      font-size: 14px;
                                      line-height: 21px;
                                      color: #ffffff;">
                                Sistema de Inventario y Soporte Técnico
                            </p>

                        </td>
                    </tr>

                    <!-- Contenido del correo -->
                    <tr>
                        <td class="email-content"
                            align="left"
                            valign="top"
                            bgcolor="#ffffff"
                            style="padding: 30px;
                                   background-color: #ffffff;
                                   font-family: Arial, Helvetica, sans-serif;
                                   font-size: 15px;
                                   line-height: 24px;
                                   color: #333333;
                                   overflow-wrap: break-word;">

                            @yield('content')

                        </td>
                    </tr>

                    <!-- Pie de página corporativo -->
                    <tr>
                        <td align="center"
                            bgcolor="#f3f4f6"
                            style="background-color: #f3f4f6;
                                   border-top: 1px solid #dddddd;
                                   padding: 20px 15px;">

                            <p style="margin: 0;
                                      font-size: 12px;
                                      line-height: 18px;
                                      font-weight: bold;
                                      color: #4b5563;">
                                RECAM LÁSER | Departamento de Sistemas
                            </p>

                            <p style="margin: 8px 0 0 0;
                                      font-size: 11px;
                                      line-height: 17px;
                                      color: #6b7280;">
                                Este correo ha sido generado automáticamente.
                                Por favor, no respondas a este mensaje.
                            </p>

                            <p style="margin: 8px 0 0 0;
                                      font-size: 11px;
                                      line-height: 17px;
                                      color: #6b7280;">
                                &copy; {{ date('Y') }} RECAM LÁSER.
                                Todos los derechos reservados.
                            </p>

                        </td>
                    </tr>

                </table>

                <!--[if mso]>
                        </td>
                    </tr>
                </table>
                <![endif]-->

            </td>
        </tr>

    </table>

</body>
</html>