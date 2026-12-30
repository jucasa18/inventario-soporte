<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\EquipmentAssignment;
use App\Models\EquipmentReturn;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EquipmentReturnService
{
    public function __construct(
        private AuditService $audit
    ) {}

    /**
     * Registrar devolución de un equipo.
     */
    public function returnEquipment(
        EquipmentAssignment $assignment,
        array $data,
        int $receivedBy
    ): EquipmentReturn {

        return DB::transaction(function () use (
            $assignment,
            $data,
            $receivedBy
        ) {

            // Bloquear el equipo.
            $equipment = Equipment::whereKey(
                $assignment->equipment_id
            )
                ->lockForUpdate()
                ->firstOrFail();

            // Bloquear la asignación.
            $currentAssignment = EquipmentAssignment::whereKey(
                $assignment->id
            )
                ->where('equipment_id', $equipment->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Verificar que la asignación esté activa.
            if ($currentAssignment->status !== 'active') {

                throw ValidationException::withMessages([
                    'assignment' =>
                        'La asignación ya no está activa.',
                ]);
            }

            // Verificar devolución existente.
            if (
                EquipmentReturn::where(
                    'assignment_id',
                    $currentAssignment->id
                )->exists()
            ) {

                throw ValidationException::withMessages([
                    'assignment' =>
                        'Esta asignación ya tiene una devolución registrada.',
                ]);
            }

            // Verificar estado del equipo.
            if ($equipment->status !== 'assigned') {

                throw ValidationException::withMessages([
                    'equipment' =>
                        'El equipo no se encuentra en estado asignado.',
                ]);
            }

            // Impedir devoluciones durante un mantenimiento.
            if (
                $equipment->maintenanceRecords()
                    ->where('status', 'in_progress')
                    ->exists()
            ) {

                throw ValidationException::withMessages([
                    'equipment' =>
                        'Primero debes finalizar el mantenimiento del equipo.',
                ]);
            }

            // Evitar inconsistencias por asignaciones duplicadas.
            if (
                EquipmentAssignment::where(
                    'equipment_id',
                    $equipment->id
                )
                    ->where('status', 'active')
                    ->where('id', '!=', $currentAssignment->id)
                    ->exists()
            ) {

                throw ValidationException::withMessages([
                    'equipment' =>
                        'El equipo tiene otra asignación activa.',
                ]);
            }

            // Validar fecha de devolución.
            $returnedAt = Carbon::parse($data['returned_at'])
                ->startOfDay();

            if (
                $returnedAt->lt(
                    $currentAssignment->assigned_at
                        ->copy()
                        ->startOfDay()
                )
            ) {

                throw ValidationException::withMessages([
                    'returned_at' =>
                        'La devolución no puede ser anterior a la asignación.',
                ]);
            }

            // Impedir que un equipo dañado quede disponible.
            if (
                $data['physical_condition'] === 'damaged'
                && $data['equipment_status'] === 'available'
            ) {

                throw ValidationException::withMessages([
                    'equipment_status' =>
                        'Un equipo dañado no puede quedar disponible.',
                ]);
            }

            // Conservar información anterior.
            $oldValues = [
                'assignment_status' => $currentAssignment->status,
                'equipment_status' => $equipment->status,
                'physical_condition' => $equipment->physical_condition,
            ];

            // Registrar devolución.
            $return = EquipmentReturn::create([

                'assignment_id' => $currentAssignment->id,
                'received_by' => $receivedBy,
                'returned_at' => $returnedAt,

                'physical_condition' =>
                    $data['physical_condition'],

                'returned_accessories' =>
                    $data['returned_accessories'] ?? [],

                'damage_description' =>
                    $data['damage_description'] ?? null,

                'observations' =>
                    $data['observations'] ?? null,
            ]);

            // Cerrar asignación.
            $currentAssignment->update([
                'status' => 'returned',
            ]);

            // Actualizar inventario.
            $equipment->update([

                'physical_condition' =>
                    $data['physical_condition'],

                'status' =>
                    $data['equipment_status'],
            ]);

            // Registrar auditoría.
            $this->audit->log(

                event: 'returned',

                module: 'equipment_assignments',

                description: 'Equipo devuelto: '
                    . $equipment->inventory_number,

                subject: $return,

                oldValues: $oldValues,

                newValues: array_merge(
                    $return->getAttributes(),
                    [
                        'assignment_status' => 'returned',
                        'equipment_status' => $equipment->status,
                    ]
                )
            );

            return $return;
        });
    }
}