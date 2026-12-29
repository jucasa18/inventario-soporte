@extends('emails.layouts.base')

@section('title', 'Activación de cuenta')

@section('content')

    <!-- Título del correo -->
    <h2 style="margin: 0 0 20px 0;
               font-size: 23px;
               line-height: 30px;
               font-weight: bold;
               color: #172554;">
        ¡Bienvenido/a!
    </h2>

    <!-- Saludo -->
    <p style="margin: 0 0 15px 0;
              font-size: 15px;
              line-height: 24px;">
        Hola <strong>{{ $name }}</strong>:
    </p>

    <p style="margin: 0 0 20px 0;
              font-size: 15px;
              line-height: 24px;">
        Se ha creado una cuenta de acceso para ti en el
        Sistema de Inventario y Soporte Técnico de RECAM LÁSER.
    </p>

    <!-- Aviso de activación -->
    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           border="0"
           bgcolor="#eff6ff"
           style="width: 100%;
                  background-color: #eff6ff;
                  border: 1px solid #bfdbfe;">

        <tr>
            <td align="center"
                valign="middle"
                style="padding: 20px;">

                <p style="margin: 0 0 8px 0;
                          font-size: 20px;
                          line-height: 28px;
                          font-weight: bold;
                          color: #172554;">
                    Activa tu cuenta de acceso
                </p>

                <p style="margin: 0;
                          font-size: 14px;
                          line-height: 22px;
                          color: #1e40af;">
                    Establece tu contraseña personal para comenzar
                    a utilizar el sistema.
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

    <!-- Instrucciones de activación -->
    <p style="margin: 0 0 20px 0;
              font-size: 15px;
              line-height: 24px;">
        Para activar tu cuenta, establece tu contraseña
        utilizando el siguiente botón:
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
                                Establecer mi contraseña
                            </a>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>

    </table>

    <!-- Información de acceso al sistema -->
    <h3 style="margin: 0 0 12px 0;
               font-size: 18px;
               line-height: 25px;
               font-weight: bold;
               color: #172554;">
        ¿Qué podrás hacer en el sistema?
    </h3>

    <table role="presentation"
           width="100%"
           cellpadding="0"
           cellspacing="0"
           border="0"
           bgcolor="#f3f4f6"
           style="width: 100%;
                  background-color: #f3f4f6;
                  border: 1px solid #e5e7eb;">

        <tr>
            <td width="30"
                align="center"
                valign="top"
                style="padding: 12px 0 12px 10px;
                       font-weight: bold;
                       color: #15803d;">
                &#10003;
            </td>

            <td valign="top"
                style="padding: 12px 15px 12px 5px;
                       font-size: 15px;
                       line-height: 22px;
                       border-bottom: 1px solid #e5e7eb;">
                Registrar solicitudes de soporte técnico.
            </td>
        </tr>

        <tr>
            <td width="30"
                align="center"
                valign="top"
                style="padding: 12px 0 12px 10px;
                       font-weight: bold;
                       color: #15803d;">
                &#10003;
            </td>

            <td valign="top"
                style="padding: 12px 15px 12px 5px;
                       font-size: 15px;
                       line-height: 22px;
                       border-bottom: 1px solid #e5e7eb;">
                Consultar el estado de tus tickets.
            </td>
        </tr>

        <tr>
            <td width="30"
                align="center"
                valign="top"
                style="padding: 12px 0 12px 10px;
                       font-weight: bold;
                       color: #15803d;">
                &#10003;
            </td>

            <td valign="top"
                style="padding: 12px 15px 12px 5px;
                       font-size: 15px;
                       line-height: 22px;
                       border-bottom: 1px solid #e5e7eb;">
                Dar seguimiento a tus solicitudes.
            </td>
        </tr>

        <tr>
            <td width="30"
                align="center"
                valign="top"
                style="padding: 12px 0 12px 10px;
                       font-weight: bold;
                       color: #15803d;">
                &#10003;
            </td>

            <td valign="top"
                style="padding: 12px 15px 12px 5px;
                       font-size: 15px;
                       line-height: 22px;">
                Revisar y validar las soluciones registradas
                por el personal de soporte técnico.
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

    <!-- Enlace alternativo -->
    <p style="margin: 0 0 12px 0;
              font-size: 14px;
              line-height: 22px;
              color: #555555;">
        Si el botón no funciona, copia y pega el siguiente enlace
        en tu navegador:
    </p>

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

        <tr>
            <td valign="top"
                style="padding: 15px;
                       font-family: Arial, Helvetica, sans-serif;
                       font-size: 12px;
                       line-height: 19px;
                       word-break: break-all;
                       word-wrap: break-word;
                       overflow-wrap: anywhere;">

                <a href="{{ $url }}"
                   target="_blank"
                   style="color: #2563eb;
                          text-decoration: underline;
                          word-break: break-all;
                          word-wrap: break-word;
                          overflow-wrap: anywhere;">
                    {{ $url }}
                </a>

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

    <!-- Aviso de seguridad -->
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
                       font-size: 14px;
                       line-height: 22px;
                       color: #78350f;">

                <p style="margin: 0 0 10px 0;
                          font-size: 16px;
                          font-weight: bold;
                          color: #92400e;">
                    Recomendaciones de seguridad
                </p>

                <p style="margin: 0 0 10px 0;">
                    Utiliza una contraseña segura y no compartas
                    tus credenciales de acceso con otras personas.
                </p>

                <p style="margin: 0 0 10px 0;">
                    El enlace de activación es personal.
                    No lo compartas ni reenvíes este correo.
                </p>

                <p style="margin: 0;">
                    Si no reconoces esta solicitud, puedes ignorar
                    este correo.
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

    <!-- Despedida -->
    <p style="margin: 0;
              font-size: 15px;
              line-height: 24px;">
        Gracias por formar parte de RECAM LÁSER.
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