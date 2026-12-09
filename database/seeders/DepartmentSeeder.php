<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Tecnologías de la Información',
                'code' => 'TI',
                'description' => 'Administración de infraestructura, sistemas y soporte técnico.',
                'is_active' => true,
            ],
            [
                'name' => 'Recursos Humanos',
                'code' => 'RH',
                'description' => 'Administración del personal y procesos de recursos humanos.',
                'is_active' => true,
            ],
            [
                'name' => 'Administración',
                'code' => 'ADM',
                'description' => 'Gestión administrativa y operativa.',
                'is_active' => true,
            ],
            [
                'name' => 'Finanzas',
                'code' => 'FIN',
                'description' => 'Control financiero y presupuestal.',
                'is_active' => true,
            ],
            [
                'name' => 'Operaciones',
                'code' => 'OPE',
                'description' => 'Coordinación de las actividades operativas.',
                'is_active' => true,
            ],
        ];

        foreach ($departments as $department) {
            Department::updateOrCreate(
                ['code' => $department['code']],
                $department
            );
        }
    }
}