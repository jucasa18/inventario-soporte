<!DOCTYPE html>
<html lang="es">
<head>

    <meta charset="UTF-8">
    <title>Resguardo de equipo</title>

    <style>

        @page {
            margin: 25px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9pt;
            color: #333333;
            line-height: 1.2;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .header {
            background-color: #172554;
            color: #ffffff;
            text-align: center;
            padding: 10px;
        }

        .header h1 {
            font-size: 19pt;
            margin: 0;
        }

        .header p {
            margin: 3px 0 0;
            font-size: 9pt;
        }

        .document-title {
            color: #172554;
            text-align: center;
            font-size: 13pt;
            margin: 12px 0;
        }

        .section-title {
            background-color: #e8edf5;
            color: #172554;
            font-weight: bold;
            padding: 5px 7px;
            margin-top: 8px;
            border-left: 3px solid #172554;
        }

        .details td {
            border: 1px solid #d5dbe5;
            padding: 5px 6px;
            vertical-align: top;
            word-wrap: break-word;
        }

        .label {
            background-color: #f5f6f8;
            font-weight: bold;
        }

        .text-box {
            border: 1px solid #d5dbe5;
            padding: 7px;
            word-wrap: break-word;
        }

        .signatures {
            margin-top: 12px;
            page-break-inside: avoid;
        }

        .signatures td {
            text-align: center;
            width: 50%;
            padding: 8px 18px;
        }

        .signature-line {
            border-top: 1px solid #333333;
            padding-top: 6px;
            margin-top: 30px;
        }

        .footer {
            border-top: 1px solid #d5dbe5;
            color: #666666;
            font-size: 7pt;
            text-align: center;
            padding-top: 6px;
            margin-top: 10px;
        }

    </style>

</head>

<body>

    @php

        $condition = \Illuminate\Support\Str::squish(
            $assignment->condition_on_delivery ?? 'Sin información registrada.'
        );

        $observations = \Illuminate\Support\Str::squish(
            $assignment->observations ?? 'Sin observaciones.'
        );

        $shortCondition = \Illuminate\Support\Str::limit($condition, 350);

        $shortObservations = \Illuminate\Support\Str::limit($observations, 350);

    @endphp

    {{-- Encabezado --}}
    <div class="header">

        <h1>RECAM LÁSER</h1>

        <p>Sistema de Inventario y Soporte Técnico</p>

    </div>

    <h2 class="document-title">
        RESGUARDO DE EQUIPO DE CÓMPUTO
    </h2>

    {{-- Información del resguardo --}}
    <div class="section-title">
        Información del resguardo
    </div>

    <table class="details">

        <tr>
            <td class="label" width="19%">Folio</td>
            <td width="47%">
                {{ $assignment->assignment_number }}
            </td>

            <td class="label" width="15%">Fecha</td>
            <td width="19%">
                {{ $assignment->assigned_at?->format('d/m/Y') }}
            </td>
        </tr>

        <tr>

            <td class="label">Registrado por</td>

            <td>
                {{ $assignment->assignedBy?->name ?? 'No registrado' }}
            </td>

            <td class="label">Estado</td>

            <td>
                {{ $assignment->status === 'active' ? 'Activa' : 'Devuelta' }}
            </td>

        </tr>

    </table>

    {{-- Datos del empleado --}}
    <div class="section-title">
        Datos del empleado responsable
    </div>

    <table class="details">

        <tr>
            <td class="label" width="19%">Empleado</td>

            <td colspan="3">
                {{ $assignment->employee?->full_name ?? 'No registrado' }}
            </td>
        </tr>

        <tr>

            <td class="label">Número</td>

            <td width="31%">
                {{ $assignment->employee?->employee_code ?? 'No registrado' }}
            </td>

            <td class="label" width="19%">Departamento</td>

            <td width="31%">
                {{ $assignment->employee?->department?->name ?? 'No registrado' }}
            </td>

        </tr>

        <tr>

            <td class="label">Puesto</td>

            <td colspan="3">
                {{ $assignment->employee?->position ?? 'No registrado' }}
            </td>

        </tr>

    </table>

    {{-- Datos del equipo --}}
    <div class="section-title">
        Características del equipo
    </div>

    <table class="details">

        <tr>

            <td class="label" width="19%">Inventario</td>

            <td width="31%">
                {{ $assignment->equipment?->inventory_number ?? 'No registrado' }}
            </td>

            <td class="label" width="19%">Serie</td>

            <td width="31%">
                {{ $assignment->equipment?->serial_number ?? 'No registrado' }}
            </td>

        </tr>

        <tr>

            <td class="label">Categoría</td>

            <td>
                {{ $assignment->equipment?->category?->name ?? 'No registrado' }}
            </td>

            <td class="label">Marca</td>

            <td>
                {{ $assignment->equipment?->brand ?? 'No registrado' }}
            </td>

        </tr>

        <tr>

            <td class="label">Modelo</td>

            <td colspan="3">
                {{ $assignment->equipment?->model ?? 'No registrado' }}
            </td>

        </tr>

        <tr>

            <td class="label">Procesador</td>

            <td colspan="3">
                {{ $assignment->equipment?->processor ?? 'No registrado' }}
            </td>

        </tr>

        <tr>

            <td class="label">Memoria RAM</td>

            <td>
                {{ $assignment->equipment?->ram ?? 'No registrado' }}
            </td>

            <td class="label">Almacenamiento</td>

            <td>
                {{ $assignment->equipment?->storage ?? 'No registrado' }}
            </td>

        </tr>

        <tr>

            <td class="label">Sistema operativo</td>

            <td>
                {{ $assignment->equipment?->operating_system ?? 'No registrado' }}
            </td>

            <td class="label">Ubicación</td>

            <td>
                {{ $assignment->equipment?->location ?? 'No registrado' }}
            </td>

        </tr>

    </table>

    {{-- Condiciones y observaciones --}}
    <div class="section-title">
        Condición física de entrega
    </div>

    <div class="text-box">
        {{ $shortCondition }}
    </div>

    <div class="section-title">
        Observaciones
    </div>

    <div class="text-box">
        {{ $shortObservations }}
    </div>

    @if($shortCondition !== $condition || $shortObservations !== $observations)

        <p style="font-size: 7pt; color: #666666;">
            Texto abreviado. Consulta la información completa en el sistema.
        </p>

    @endif

    {{-- Firmas --}}
    <div class="signatures">

        <p>
            Confirmación de entrega y recepción del equipo descrito.
        </p>

        <table>

            <tr>

                <td>

                    <div class="signature-line">

                        <strong>
                            {{ $assignment->assignedBy?->name ?? 'Responsable de entrega' }}
                        </strong>

                        <br>

                        Entregó

                    </div>

                </td>

                <td>

                    <div class="signature-line">

                        <strong>
                            {{ $assignment->employee?->full_name ?? 'Empleado' }}
                        </strong>

                        <br>

                        Recibió

                    </div>

                </td>

            </tr>

        </table>

    </div>

    {{-- Pie de página --}}
    <div class="footer">

        RECAM LÁSER | Departamento de Sistemas

        <br>

        Documento generado el {{ now()->format('d/m/Y H:i') }}

    </div>

</body>
</html>