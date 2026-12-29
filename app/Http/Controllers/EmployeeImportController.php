<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\User;
use App\Models\Role;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class EmployeeImportController extends Controller
{
    /**
     * Mostrar formulario de importación.
     */
    public function create()
    {
        return view('employees.import');
    }

    /**
     * Importar empleados desde Excel.
     */
    public function store(Request $request, AuditService $audit)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx', 'max:4096'],
        ]);

        $headers = [
            'employee_code',
            'first_name',
            'last_name',
            'email',
            'phone',
            'position',
            'department',
            'hire_date',
            'status',
            'password',
        ];

        // Leer el archivo Excel.
        try {
            $reader = IOFactory::createReader('Xlsx');
            $reader->setReadDataOnly(true);
            $reader->setLoadSheetsOnly('Importar');

            $spreadsheet = $reader->load(
                $request->file('file')->getPathname()
            );

            $sheet = $spreadsheet->getSheetByName('Importar');

            if (!$sheet) {
                throw new \RuntimeException('Hoja Importar no encontrada.');
            }

            $lastRow = $sheet->getHighestDataRow();

            if ($lastRow < 2 || $lastRow > 1001) {
                throw new \RuntimeException('Cantidad de registros no válida.');
            }

            // Impedir el uso de fórmulas.
            for ($row = 1; $row <= $lastRow; $row++) {
                foreach (range('A', 'J') as $column) {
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
                'A1:J' . $lastRow,
                null,
                false,
                false,
                false
            );

            $spreadsheet->disconnectWorksheets();

        } catch (\Throwable $e) {

            return back()->withErrors([
                'file' => 'No se pudo leer el archivo Excel.',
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

        // Obtener rol de empleado.
        $role = Role::where('slug', 'empleado')
            ->where('is_active', true)
            ->firstOrFail();

        // Identificar correos repetidos dentro del archivo.
        $emailCounts = [];

        foreach ($rows as $row) {

            $email = Str::lower(trim((string) ($row[3] ?? '')));

            if ($email !== '') {
                $emailCounts[$email] = ($emailCounts[$email] ?? 0) + 1;
            }
        }

        // Equivalencias de departamentos.
        $departmentCodes = [
            'RH' => 'RH',
            'RECURSOS HUMANOS' => 'RH',

            'SISTEMAS' => 'TI',
            'TECNOLOGIAS DE LA INFORMACION' => 'TI',

            'CONTABILIDAD' => 'CONT',
            'INGENIERIA' => 'ING',
            'COMERCIAL' => 'COM',
            'LOGISTICA' => 'LOG',
            'ASEGURAMIENTO DE CALIDAD' => 'CAL',
            'PRODUCCION' => 'PROD',
            'COMPRAS' => 'COMP',
            'CONTRALORIA' => 'CTRL',
            'MANTENIMIENTO' => 'MANT',
            'SEGURIDAD E HIGIENE' => 'SEH',

            'ADMINISTRACION' => 'ADM',
            'FINANZAS' => 'FIN',
            'OPERACIONES' => 'OPE',
        ];

        $imported = 0;
        $accountsCreated = 0;
        $skipped = 0;
        $pending = [];
        $errors = [];
        $seenCodes = [];

        DB::transaction(function () use (
            $rows,
            $headers,
            $role,
            $departmentCodes,
            $emailCounts,
            $audit,
            &$imported,
            &$accountsCreated,
            &$skipped,
            &$pending,
            &$errors,
            &$seenCodes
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

                // Conservar la contraseña exactamente como está.
                $password = $data['password'];

                unset($data['password']);

                // Convertir fecha de ingreso.
                if (is_int($data['hire_date'])
                    || is_float($data['hire_date'])) {

                    $data['hire_date'] = Date::excelToDateTimeObject(
                        $data['hire_date']
                    )->format('Y-m-d');
                }

                // Limpiar campos, excepto la contraseña.
                $data = array_map(function ($value) {

                    if ($value === null) {
                        return null;
                    }

                    $value = trim((string) $value);

                    return $value === '' ? null : $value;

                }, $data);

                $employeeCode = $data['employee_code'] ?? '';

                $normalizedCode = Str::lower($employeeCode);

                // Evitar códigos repetidos en el Excel.
                if (isset($seenCodes[$normalizedCode])) {

                    $errors['row_' . $rowNumber] =
                        "Fila {$rowNumber}: código de empleado repetido.";

                    continue;
                }

                $seenCodes[$normalizedCode] = true;

                // No modificar empleados existentes.
                if (
                    Employee::withTrashed()
                        ->where('employee_code', $employeeCode)
                        ->exists()
                ) {
                    $skipped++;
                    continue;
                }

                // Buscar departamento.
                $departmentName = Str::upper(
                    Str::ascii($data['department'] ?? '')
                );

                $departmentCode =
                    $departmentCodes[$departmentName] ?? null;

                $data['department_id'] = Department::where(
                    'code',
                    $departmentCode
                )
                    ->where('is_active', true)
                    ->value('id');

                unset($data['department']);

                // Validar disponibilidad del correo.
                $email = Str::lower($data['email'] ?? '');

                $emailAvailable = $email !== ''
                    && ($emailCounts[$email] ?? 0) === 1
                    && filter_var($email, FILTER_VALIDATE_EMAIL)
                    && !Employee::withTrashed()
                        ->where('email', $email)->exists()
                    && !User::where('email', $email)->exists();

                $data['email'] = $emailAvailable ? $email : null;

                // Validar datos del empleado.
                $validator = Validator::make($data, [

                    'employee_code' => [
                        'required',
                        'string',
                        'max:30',
                        'unique:employees,employee_code',
                    ],

                    'first_name' => ['required', 'string', 'max:100'],
                    'last_name' => ['required', 'string', 'max:150'],

                    'email' => [
                        'nullable',
                        'email',
                        'max:255',
                        'unique:employees,email',
                    ],

                    'phone' => ['nullable', 'string', 'max:20'],
                    'position' => ['nullable', 'string', 'max:100'],

                    'department_id' => [
                        'required',
                        'exists:departments,id',
                    ],

                    'hire_date' => ['nullable', 'date_format:Y-m-d'],

                    'status' => [
                        'required',
                        Rule::in(['active', 'inactive']),
                    ],

                ], [
                    'department_id.required' =>
                        'El departamento no existe o está inactivo.',
                ]);

                if ($validator->fails()) {

                    $errors['row_' . $rowNumber] =
                        "Fila {$rowNumber}: "
                        . implode(' ', $validator->errors()->all());

                    continue;
                }

                // Registrar empleado.
                $employee = Employee::create(
                    $validator->validated()
                );

                $imported++;

                $user = null;

                // Crear cuenta solo si existen credenciales válidas.
                if (
                    $emailAvailable
                    && is_string($password)
                    && $password !== ''
                    && strlen($password) <= 72
                ) {

                    $user = User::create([
                        'name' => $employee->full_name,
                        'email' => $employee->email,

                        'password' => Hash::make($password),

                        'role_id' => $role->id,
                        'employee_id' => $employee->id,

                        'is_active' => $employee->status === 'active',
                    ]);

                    $accountsCreated++;

                } else {

                    $pending[] = $employee->employee_code;
                }

                // Registrar auditoría sin incluir contraseñas.
                $audit->log(
                    event: 'created',
                    module: 'employees',
                    description: 'Empleado importado: '
                        . $employee->employee_code,
                    subject: $employee,
                    newValues: array_merge(
                        $employee->getAttributes(),
                        [
                            'account_created' => $user !== null,
                            'user_id' => $user?->id,
                        ]
                    )
                );
            }

            // Cancelar toda la carga si existen errores.
            if (!empty($errors)) {
                throw ValidationException::withMessages($errors);
            }
        });

        $response = redirect()
            ->route('employees.index')
            ->with(
                'success',
                "Empleados importados: {$imported}. "
                . "Cuentas creadas: {$accountsCreated}. "
                . "Empleados existentes omitidos: {$skipped}."
            );

        if (!empty($pending)) {

            $response->with(
                'warning',
                'Empleados registrados sin cuenta de acceso: '
                . count($pending)
                . '. Códigos: '
                . implode(', ', $pending)
            );
        }

        return $response;
    }
}