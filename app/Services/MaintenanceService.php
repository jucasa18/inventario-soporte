<?php

namespace App\Services;

use App\Models\Equipment;
use App\Models\MaintenanceRecord;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MaintenanceService
{
    public function __construct(
        private AuditService $audit
    ) {}

    /**
     * Programar mantenimiento.
     */
    public function schedule(array $data): MaintenanceRecord
    {
        return DB::transaction(function () use ($data) {

            $equipment = Equipment::whereKey($data['equipment_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($equipment->status === 'retired') {

                throw ValidationException::withMessages([
                    'equipment_id' =>
                        'No se puede programar mantenimiento a un equipo retirado.',
                ]);
            }

            $this->verifyAssignment($equipment);

            // Evitar mantenimientos abiertos duplicados.
            if (
                MaintenanceRecord::where('equipment_id', $equipment->id)
                    ->whereIn('status', ['scheduled', 'in_progress'])
                    ->exists()
            ) {

                throw ValidationException::withMessages([
                    'equipment_id' =>
                        'El equipo ya tiene un mantenimiento abierto.',
                ]);
            }

            // Verificar técnico responsable.
            $this->verifyTechnician($data['technician_id']);

            $record = MaintenanceRecord::create([

                'equipment_id' => $equipment->id,

                'technician_id' => $data['technician_id'],

                'maintenance_type' => $data['maintenance_type'],

                'scheduled_date' => $data['scheduled_date'],

                'description' => $data['description'] ?? null,

                'status' => 'scheduled',

            ]);

            $this->audit->log(

                event: 'scheduled',

                module: 'maintenance',

                description: 'Mantenimiento programado: '
                    . $equipment->inventory_number,

                subject: $record,

                newValues: $record->getAttributes()

            );

            return $record;
        });
    }

    /**
     * Iniciar mantenimiento.
     */
    public function start(MaintenanceRecord $record): MaintenanceRecord
    {
        return DB::transaction(function () use ($record) {

            [$equipment, $maintenance] = $this->lockRecords($record);

            if (
                $maintenance->status !== 'scheduled'
                || $equipment->status === 'retired'
            ) {

                throw ValidationException::withMessages([
                    'maintenance' =>
                        'No se puede iniciar este mantenimiento.',
                ]);
            }

            $this->verifyTechnician($maintenance->technician_id);

            $hasAssignment = $this->verifyAssignment($equipment);

            $oldValues = array_merge(
                $maintenance->getAttributes(),
                ['equipment_status' => $equipment->status]
            );

            $maintenance->update([

                'status' => 'in_progress',

                'started_at' => now(),

            ]);

            // Mantener los resguardos activos.
            if (!$hasAssignment) {

                $equipment->update([
                    'status' => 'maintenance',
                ]);
            }

            $this->audit->log(

                event: 'started',

                module: 'maintenance',

                description: 'Mantenimiento iniciado: '
                    . $equipment->inventory_number,

                subject: $maintenance,

                oldValues: $oldValues,

                newValues: array_merge(
                    $maintenance->getAttributes(),
                    ['equipment_status' => $equipment->status]
                )

            );

            return $maintenance;
        });
    }

    /**
     * Finalizar mantenimiento.
     */
    public function complete(
        MaintenanceRecord $record,
        array $data
    ): MaintenanceRecord {

        return DB::transaction(function () use ($record, $data) {

            [$equipment, $maintenance] = $this->lockRecords($record);

            if ($maintenance->status !== 'in_progress') {

                throw ValidationException::withMessages([
                    'maintenance' =>
                        'El mantenimiento no se encuentra en proceso.',
                ]);
            }

            $hasAssignment = $this->verifyAssignment($equipment);

            if (!$hasAssignment && $equipment->status !== 'maintenance') {

                throw ValidationException::withMessages([
                    'equipment_status' =>
                        'El estado actual del equipo no es consistente.',
                ]);
            }

            $newStatus = $hasAssignment
                ? 'assigned'
                : ($data['equipment_status'] ?? null);

            if (
                !$hasAssignment
                && !in_array($newStatus, ['available', 'unavailable'], true)
            ) {

                throw ValidationException::withMessages([
                    'equipment_status' =>
                        'Selecciona el estado final del equipo.',
                ]);
            }

            if (
                $data['physical_condition'] === 'damaged'
                && $newStatus === 'available'
            ) {

                throw ValidationException::withMessages([
                    'equipment_status' =>
                        'Un equipo dañado no puede quedar disponible.',
                ]);
            }

            $oldValues = array_merge(
                $maintenance->getAttributes(),
                [
                    'equipment_status' => $equipment->status,
                    'physical_condition' => $equipment->physical_condition,
                ]
            );

            $maintenance->update([

                'status' => 'completed',

                'completed_at' => now(),

                'work_performed' => $data['work_performed'],

                'parts_used' => $data['parts_used'] ?? [],

                'cost' => $data['cost'] ?? null,

                'next_maintenance_date' =>
                    $data['next_maintenance_date'] ?? null,

                'observations' => $data['observations'] ?? null,

            ]);

            $equipment->update([

                'status' => $newStatus,

                'physical_condition' => $data['physical_condition'],

            ]);

            $this->audit->log(

                event: 'completed',

                module: 'maintenance',

                description: 'Mantenimiento finalizado: '
                    . $equipment->inventory_number,

                subject: $maintenance,

                oldValues: $oldValues,

                newValues: array_merge(
                    $maintenance->getAttributes(),
                    [
                        'equipment_status' => $equipment->status,
                        'physical_condition' => $equipment->physical_condition,
                    ]
                )

            );

            return $maintenance;
        });
    }

    /**
     * Cancelar mantenimiento programado.
     */
    public function cancel(MaintenanceRecord $record): MaintenanceRecord
    {
        return DB::transaction(function () use ($record) {

            [$equipment, $maintenance] = $this->lockRecords($record);

            if ($maintenance->status !== 'scheduled') {

                throw ValidationException::withMessages([
                    'maintenance' =>
                        'Solo pueden cancelarse mantenimientos programados.',
                ]);
            }

            $oldValues = $maintenance->getAttributes();

            $maintenance->update([
                'status' => 'cancelled',
            ]);

            $this->audit->log(

                event: 'cancelled',

                module: 'maintenance',

                description: 'Mantenimiento cancelado: '
                    . $equipment->inventory_number,

                subject: $maintenance,

                oldValues: $oldValues,

                newValues: $maintenance->getAttributes()

            );

            return $maintenance;
        });
    }

    /**
     * Bloquear equipo y mantenimiento.
     */
    private function lockRecords(MaintenanceRecord $record): array
    {
        $equipment = Equipment::whereKey($record->equipment_id)
            ->lockForUpdate()
            ->firstOrFail();

        $maintenance = MaintenanceRecord::whereKey($record->id)
            ->where('equipment_id', $equipment->id)
            ->lockForUpdate()
            ->firstOrFail();

        return [$equipment, $maintenance];
    }

    /**
     * Verificar consistencia de resguardos.
     */
    private function verifyAssignment(Equipment $equipment): bool
    {
        $activeAssignments = $equipment->assignments()
            ->where('status', 'active')
            ->count();

        if (
            $activeAssignments > 1
            || (($activeAssignments === 1) !== ($equipment->status === 'assigned'))
        ) {

            throw ValidationException::withMessages([
                'equipment_id' =>
                    'El equipo presenta inconsistencias en sus asignaciones.',
            ]);
        }

        return $activeAssignments === 1;
    }

    /**
     * Verificar técnico activo.
     */
    private function verifyTechnician(?int $technicianId): void
    {
        $exists = User::whereKey($technicianId)
            ->where('is_active', true)
            ->whereHas('role', function ($query) {

                $query->where('slug', 'tecnico-soporte')
                    ->where('is_active', true);

            })
            ->exists();

        if (!$exists) {

            throw ValidationException::withMessages([
                'technician_id' =>
                    'El técnico seleccionado no existe o está inactivo.',
            ]);
        }
    }
}