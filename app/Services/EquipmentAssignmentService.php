<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\Employee;
use App\Models\EquipmentAssignment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EquipmentAssignmentService
{
    public function __construct(
        private AuditService $audit
    ) {}

    /**
     * Asignar un equipo a un empleado.
     */
    public function assign(
        array $data,
        int $assignedBy
    ): EquipmentAssignment {

        return DB::transaction(function () use ($data, $assignedBy) {

            // Bloquear el equipo durante la asignación.
            $equipment = Equipment::whereKey($data['equipment_id'])
                ->lockForUpdate()
                ->first();

            if (!$equipment) {
                throw ValidationException::withMessages([
                    'equipment_id' => 'El equipo no existe.',
                ]);
            }

            // Verificar disponibilidad del equipo.
            if ($equipment->status !== 'available') {
                throw ValidationException::withMessages([
                    'equipment_id' => 'El equipo no está disponible.',
                ]);
            }

            // Impedir asignaciones durante un mantenimiento.
                    if (
                        $equipment->maintenanceRecords()
                            ->where('status', 'in_progress')
                            ->exists()
                    ) {

                        throw ValidationException::withMessages([
                            'equipment_id' =>
                                'El equipo tiene un mantenimiento en proceso.',
                        ]);
                    }

            // Impedir asignaciones activas duplicadas.
            $activeAssignment = EquipmentAssignment::where(
                'equipment_id',
                $equipment->id
            )
                ->where('status', 'active')
                ->exists();

            if ($activeAssignment) {
                throw ValidationException::withMessages([
                    'equipment_id' => 'El equipo ya tiene una asignación activa.',
                ]);
            }

            // Consultar empleado.
            $employee = Employee::whereKey($data['employee_id'])
                ->lockForUpdate()
                ->first();

            if (!$employee || $employee->status !== 'active') {
                throw ValidationException::withMessages([
                    'employee_id' => 'El empleado no existe o está inactivo.',
                ]);
            }

            // Generar folio de resguardo.
            $assignmentNumber = 'RES-'
                . now()->format('Ymd')
                . '-'
                . Str::ulid();

            // Registrar la asignación.
            $assignment = EquipmentAssignment::create([
                'equipment_id' => $equipment->id,
                'employee_id' => $employee->id,
                'assigned_by' => $assignedBy,
                'assignment_number' => $assignmentNumber,
                'assigned_at' => $data['assigned_at'],
                'status' => 'active',
                'condition_on_delivery' =>
                    $data['condition_on_delivery'] ?? null,
                'observations' =>
                    $data['observations'] ?? null,
            ]);

            // Actualizar el estado del equipo.
            $equipment->update([
                'status' => 'assigned',
            ]);

            // Registrar auditoría.
            $this->audit->log(
                event: 'assigned',
                module: 'equipment_assignments',
                description: 'Equipo asignado: '
                    . $equipment->inventory_number
                    . ' al empleado '
                    . $employee->employee_code,
                subject: $assignment,
                oldValues: [
                    'equipment_status' => 'available',
                ],
                newValues: array_merge(
                    $assignment->getAttributes(),
                    [
                        'equipment_status' => 'assigned',
                    ]
                )
            );

            return $assignment;
        });
    }
}