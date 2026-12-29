<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class EquipmentImportController extends Controller
{
    /**
     * Mostrar formulario de importación.
     */
    public function create()
    {
        return view('equipment.import');
    }

    /**
     * Importar equipos desde un archivo Excel.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx', 'max:4096'],
        ]);

        $headers = [
            'inventory_number',
            'serial_number',
            'category',
            'equipment_type',
            'brand',
            'model',
            'processor',
            'ram',
            'storage',
            'operating_system',
            'physical_condition',
            'status',
            'location',
            'purchase_date',
            'warranty_expiration',
            'supplier',
            'purchase_price',
            'description',
            'observations',
        ];

        // Leer únicamente la hoja Importar.
        try {
            $reader = IOFactory::createReader('Xlsx');
            $reader->setReadDataOnly(true);
            $reader->setLoadSheetsOnly('Importar');

            $spreadsheet = $reader->load(
                $request->file('file')->getPathname()
            );

            $sheet = $spreadsheet->getSheetByName('Importar');

            if (!$sheet) {
                throw new \RuntimeException(
                    'No existe la hoja Importar.'
                );
            }

            $lastRow = $sheet->getHighestDataRow();

            if ($lastRow > 1001) {
                throw new \RuntimeException(
                    'El archivo supera el límite de registros.'
                );
            }

            $rows = $sheet->rangeToArray(
                'A1:S' . $lastRow,
                null,
                false,
                false,
                false
            );

            $spreadsheet->disconnectWorksheets();

        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'file' => 'No se pudo leer el archivo. Verifica que '
                    . 'contenga la hoja Importar y un máximo de 1000 equipos.',
            ]);
        }

        // Verificar encabezados.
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
        $errors = [];

        DB::transaction(function () use (
            $rows,
            $headers,
            &$imported,
            &$errors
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

                // No permitir fórmulas.
                if (collect($row)->contains(
                    fn ($value) => is_string($value)
                        && str_starts_with(ltrim($value), '=')
                )) {
                    $errors['row_' . $rowNumber] =
                        "Fila {$rowNumber}: no se permiten fórmulas.";

                    continue;
                }

                $data = array_combine($headers, $row);

                // Convertir fechas de Excel.
                foreach (['purchase_date', 'warranty_expiration'] as $field) {
                    $value = $data[$field];

                    if (is_numeric($value)
                        && $value >= 1
                        && $value <= 2958465) {

                        $data[$field] = Date::excelToDateTimeObject(
                            (float) $value
                        )->format('Y-m-d');
                    }
                }

                // Limpiar valores.
                $data = array_map(function ($value) {
                    if ($value === null) {
                        return null;
                    }

                    $value = trim((string) $value);

                    return $value === '' ? null : $value;
                }, $data);

                // Buscar una categoría activa.
                $data['category_id'] = EquipmentCategory::where(
                    'name',
                    $data['category']
                )
                    ->where('is_active', true)
                    ->value('id');

                unset($data['category']);

                // Validar información.
                $validator = Validator::make($data, [
                    'inventory_number' => [
                        'required',
                        'string',
                        'max:50',
                        'unique:equipment,inventory_number',
                    ],

                    'serial_number' => [
                        'nullable',
                        'string',
                        'max:100',
                        'unique:equipment,serial_number',
                    ],

                    'category_id' => [
                        'required',
                        'exists:equipment_categories,id',
                    ],

                    'equipment_type' => ['required', 'string', 'max:50'],
                    'brand' => ['nullable', 'string', 'max:100'],
                    'model' => ['nullable', 'string', 'max:150'],
                    'processor' => ['nullable', 'string', 'max:150'],
                    'ram' => ['nullable', 'string', 'max:50'],
                    'storage' => ['nullable', 'string', 'max:100'],
                    'operating_system' => ['nullable', 'string', 'max:100'],

                    'physical_condition' => [
                        'required',
                        Rule::in(['new', 'good', 'regular', 'damaged']),
                    ],

                    'status' => [
                        'required',
                        Rule::in([
                            'available',
                            'maintenance',
                            'unavailable',
                            'retired',
                        ]),
                    ],

                    'location' => ['nullable', 'string', 'max:150'],

                    'purchase_date' => [
                        'nullable',
                        'date_format:Y-m-d',
                    ],

                    'warranty_expiration' => [
                        'nullable',
                        'date_format:Y-m-d',
                    ],

                    'supplier' => ['nullable', 'string', 'max:150'],
                    'purchase_price' => ['nullable', 'numeric', 'min:0'],
                    'description' => ['nullable', 'string'],
                    'observations' => ['nullable', 'string'],

                ], [
                    'category_id.required' =>
                        'La categoría no existe o está inactiva.',

                    'inventory_number.unique' =>
                        'El número de inventario está duplicado.',

                    'serial_number.unique' =>
                        'El número de serie está duplicado.',

                    'physical_condition.required' =>
                        'Debes indicar la condición física.',

                    'physical_condition.in' =>
                        'La condición física no es válida.',

                    'status.required' =>
                        'Debes indicar el estado del equipo.',

                    'status.in' =>
                        'El estado del equipo no es válido.',
                ]);

                if ($validator->fails()) {
                    $errors['row_' . $rowNumber] =
                        "Fila {$rowNumber}: "
                        . implode(' ', $validator->errors()->all());

                    continue;
                }

                Equipment::create($validator->validated());

                $imported++;
            }

            // Cancelar toda la importación si hay errores.
            if (!empty($errors)) {
                throw ValidationException::withMessages($errors);
            }

            if ($imported === 0) {
                throw ValidationException::withMessages([
                    'file' => 'El archivo no contiene equipos para importar.',
                ]);
            }
        });

        return redirect()
            ->route('equipment.index')
            ->with(
                'success',
                "Se importaron {$imported} equipos correctamente."
            );
    }
}