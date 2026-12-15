<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #334155;
        }

        .header {
            background-color: #172554;
            color: white;
            padding: 20px;
        }

        .header h1 {
            font-size: 20px;
            margin: 0 0 5px;
        }

        .header p {
            margin: 0;
            font-size: 10px;
        }

        .folio {
            text-align: right;
            color: #1e40af;
            font-size: 16px;
            font-weight: bold;
            margin: 20px 0;
        }

        .section-title {
            background-color: #e2e8f0;
            padding: 9px;
            font-weight: bold;
            color: #172554;
            margin-top: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 9px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .label {
            width: 28%;
            font-weight: bold;
            background-color: #f8fafc;
        }

        .description {
            min-height: 90px;
            line-height: 1.6;
        }

        .footer {
            margin-top: 35px;
            padding-top: 10px;
            border-top: 1px solid #cbd5e1;
            text-align: center;
            color: #64748b;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>INVENTARIO Y SOPORTE TÉCNICO</h1>
        <p>Comprobante de registro de solicitud de soporte</p>
    </div>

    <div class="folio">
        FOLIO: {{ $ticket->ticket_number }}
    </div>

    <div class="section-title">INFORMACIÓN DEL SOLICITANTE</div>

    <table>
        <tr>
            <td class="label">Solicitante</td>
            <td>{{ $ticket->employee?->first_name }} {{ $ticket->employee?->last_name }}</td>
        </tr>
        <tr>
            <td class="label">Departamento</td>
            <td>{{ $ticket->employee?->department?->name ?? 'No especificado' }}</td>
        </tr>
        <tr>
            <td class="label">Fecha de registro</td>
            <td>{{ $ticket->created_at?->format('d/m/Y H:i') }}</td>
        </tr>
    </table>

    <div class="section-title">DETALLES DEL TICKET</div>

    <table>
        <tr>
            <td class="label">Título</td>
            <td>{{ $ticket->title }}</td>
        </tr>
        <tr>
            <td class="label">Categoría</td>
            <td>{{ $ticket->category?->name }}</td>
        </tr>
        <tr>
            <td class="label">Prioridad</td>
            <td>{{ config('tickets.priorities')[$ticket->priority] ?? $ticket->priority }}</td>
        </tr>
        <tr>
            <td class="label">Estado</td>
            <td>{{ config('tickets.statuses')[$ticket->status] ?? $ticket->status }}</td>
        </tr>
        <tr>
            <td class="label">Equipo</td>
            <td>
                {{ $ticket->equipment?->inventory_number ?? 'No especificado' }}
            </td>
        </tr>
        <tr>
            <td class="label">Fecha límite de atención</td>
            <td>{{ $ticket->due_at?->format('d/m/Y H:i') ?? 'No especificada' }}</td>
        </tr>
    </table>

    <div class="section-title">DESCRIPCIÓN DEL PROBLEMA</div>

    <table>
        <tr>
            <td class="description">
                {{ $ticket->description }}
            </td>
        </tr>
    </table>

    <div class="footer">
        Este documento es el comprobante de registro de tu solicitud.
        Conserva el folio para consultar el estado de tu ticket.
        <br>
        Sistema de Inventario y Soporte Técnico
    </div>

</body>
</html>