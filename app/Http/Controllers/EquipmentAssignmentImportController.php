<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Employee;
use App\Models\EquipmentAssignment;
use App\Services\EquipmentAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class EquipmentAssignmentImportController extends Controller
{
    /**
     * Mostrar formulario de importación.
     */
    public function create()
    {
        return view('equipment-assignments.import');
    }

    /**
     * Importar asignaciones.
     */
    public function store(
        Request $request,
        EquipmentAssignmentService $service
    ) {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx', 'max:4096'],

            'default_assigned_at' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
        ]);

        $headers = [
            'inventory_number',
            'employee_code',
            'Empleado',
            'Usuario en inventario',
            'Estado laboral',
            'Confirmación',
            'assigned_at',
            'condition_on_delivery',
            'observations',
            'Revisión',
            'Criterio de vinculación',
            'Fila original',
        ];

        // Leer el Excel.
        try {

            $reader = IOFactory::createReader('Xlsx');
            $reader->setReadDataOnly(true);
            $reader->setLoadSheetsOnly('Relacion');

            $spreadsheet = $reader->load(
                $request->file('file')->getPathname()
            );

            $sheet = $spreadsheet->getSheetByName('Relacion');

            if (!$sheet) {
                throw new \RuntimeException('Hoja Relacion no encontrada.');
            }

            $lastRow = $sheet->getHighestDataRow();

            if ($lastRow < 2 || $lastRow > 1001) {
                throw new \RuntimeException('Cantidad de registros no válida.');
            }

            // No permitir fórmulas.
            for ($row = 1; $row <= $lastRow; $row++) {

                foreach (range('A', 'L') as $column) {

                    if (
                        $sheet->getCell($column . $row)->getDataType()
                        === DataType::TYPE_FORMULA
                    ) {
                        return back()->withErrors([
                            'file' => "La fila {$row} contiene una fórmula.",
                        ]);
                    }
                }
            }

            $rows = $sheet->rangeToArray(
                'A1:L' . $lastRow,
                null,
                false,
                false,
                false
            );

            $spreadsheet->disconnectWorksheets();

        } catch (\Throwable $e) {

            return back()->withErrors([
                'file' => 'No se pudo leer la hoja Relacion del archivo.',
            ]);
        }

        // Validar encabezados.
        $fileHeaders = array_map(
            fn ($value) => trim((string) $value),
            array_shift($rows)
        );

        if ($fileHeaders !== $headers) {

            return back()->withErrors([
                'file' => 'Los encabezados no coinciden con la plantilla.',
            ]);
        }

        $imported = 0;
        $skipped = 0;
        $pending = 0;
        $confirmed = 0;
        $errors = [];
        $seenEquipment = [];

        DB::transaction(function () use (
            $rows,
            $headers,
            $request,
            $service,
            &$imported,
            &$skipped,
            &$pending,
            &$confirmed,
            &$errors,
            &$seenEquipment
        ) {

            foreach ($rows as $index => $row) {

                $rowNumber = $index + 2;

                // Omitir filas vacías.
                if (collect($row)->every(
                    fn ($value) => $value === null
                        || trim((string) $value) === ''
                )) {
                    continue;
                }

                $data = array_combine($headers, $row);

                $confirmation = Str::lower(
                    trim((string) $data['Confirmación'])
                );

                // Omitir relaciones no confirmadas.
                if (in_array($confirmation, ['', 'pendiente', 'descartada'])) {
                    $pending++;
                    continue;
                }

                if ($confirmation !== 'confirmada') {

                    $errors['row_' . $rowNumber] =
                        "Fila {$rowNumber}: confirmación no válida.";

                    continue;
                }

                $confirmed++;

                $inventoryNumber = trim(
                    (string) $data['inventory_number']
                );

                $employeeCode = trim(
                    (string) $data['employee_code']
                );

                // Preparar fecha de asignación.
                $assignedAt = $data['assigned_at'];

                $observations = trim(
                    (string) $data['observations']
                );

                if (is_numeric($assignedAt)
                    && $assignedAt >= 1
                    && $assignedAt <= 2958465) {

                    $assignedAt = Date::excelToDateTimeObject(
                        (float) $assignedAt
                    )->format('Y-m-d');
                }

                // Permitir una fecha de regularización autorizada.
                if (empty($assignedAt)
                    && $request->filled('default_assigned_at')) {

                    $assignedAt = $request->default_assigned_at;

                    $observations = trim(
                        $observations
                        . "\nFecha de regularización del inventario; "
                        . 'fecha histórica de entrega no disponible.'
                    );
                }

                // Validar datos.
                $validator = Validator::make([

                    'inventory_number' => $inventoryNumber,
                    'employee_code' => $employeeCode,
                    'assigned_at' => $assignedAt,

                    'condition_on_delivery' =>
                        trim((string) $data['condition_on_delivery']),

                    'observations' => $observations,

                ], [

                    'inventory_number' => [
                        'required', 'string', 'max:50',
                    ],

                    'employee_code' => [
                        'required', 'string', 'max:30',
                    ],

                    'assigned_at' => [
                        'required',
                        'date_format:Y-m-d',
                        'before_or_equal:today',
                    ],

                    'condition_on_delivery' => [
                        'nullable', 'string', 'max:2000',
                    ],

                    'observations' => [
                        'nullable', 'string', 'max:5000',
                    ],
                ]);

                if ($validator->fails()) {

                    $errors['row_' . $rowNumber] =
                        "Fila {$rowNumber}: "
                        . implode(' ', $validator->errors()->all());

                    continue;
                }

                // Evitar equipos repetidos dentro del Excel.
                $normalizedNumber = Str::lower($inventoryNumber);

                if (isset($seenEquipment[$normalizedNumber])) {

                    $errors['row_' . $rowNumber] =
                        "Fila {$rowNumber}: equipo repetido.";

                    continue;
                }

                $seenEquipment[$normalizedNumber] = true;

                // Buscar equipo.
                $equipment = Equipment::where(
                    'inventory_number',
                    $inventoryNumber
                )
                    ->lockForUpdate()
                    ->first();

                if (!$equipment) {

                    $errors['row_' . $rowNumber] =
                        "Fila {$rowNumber}: equipo {$inventoryNumber} no encontrado.";

                    continue;
                }

                // Buscar empleado activo.
                $employee = Employee::where(
                    'employee_code',
                    $employeeCode
                )
                    ->where('status', 'active')
                    ->first();

                if (!$employee) {

                    $errors['row_' . $rowNumber] =
                        "Fila {$rowNumber}: empleado {$employeeCode} "
                        . 'no encontrado o inactivo.';

                    continue;
                }

                // Revisar asignaciones existentes.
                $existing = EquipmentAssignment::where(
                    'equipment_id',
                    $equipment->id
                )
                    ->where('status', 'active')
                    ->first();

                if ($existing) {

                    if (
                        (int) $existing->employee_id === (int) $employee->id
                        && $equipment->status === 'assigned'
                    ) {
                        $skipped++;
                        continue;
                    }

                    $errors['row_' . $rowNumber] =
                        "Fila {$rowNumber}: el equipo tiene una "
                        . 'asignación activa incompatible.';

                    continue;
                }

                // Registrar mediante el servicio compartido.
                try {

                    $service->assign([

                        'equipment_id' => $equipment->id,

                        'employee_id' => $employee->id,

                        'assigned_at' => $assignedAt,

                        'condition_on_delivery' =>
                            $data['condition_on_delivery'] ?: null,

                        'observations' => $observations ?: null,

                    ], $request->user()->id);

                    $imported++;

                } catch (ValidationException $exception) {

                    $errors['row_' . $rowNumber] =
                        "Fila {$rowNumber}: "
                        . implode(
                            ' ',
                            array_merge(...array_values($exception->errors()))
                        );
                }
            }

            // Cancelar la carga completa si hay errores.
            if (!empty($errors)) {
                throw ValidationException::withMessages($errors);
            }

            if ($confirmed === 0) {

                throw ValidationException::withMessages([
                    'file' => 'No existen relaciones confirmadas para importar.',
                ]);
            }
        });

        return redirect()
            ->route('equipment-assignments.index')
            ->with(
                'success',
                "Asignaciones importadas: {$imported}. "
                . "Asignaciones existentes omitidas: {$skipped}. "
                . "Relaciones no confirmadas omitidas: {$pending}."
            );
    }
}