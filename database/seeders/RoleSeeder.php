<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrador',
                'slug' => 'administrador',
                'description' => 'Acceso completo a todos los módulos del sistema.',
                'is_active' => true,
            ],
            [
                'name' => 'Supervisor',
                'slug' => 'supervisor',
                'description' => 'Supervisión de operaciones y consulta de reportes.',
                'is_active' => true,
            ],
            [
                'name' => 'Técnico de soporte',
                'slug' => 'tecnico-soporte',
                'description' => 'Gestión de tickets, equipos y mantenimientos.',
                'is_active' => true,
            ],
            [
                'name' => 'Empleado',
                'slug' => 'empleado',
                'description' => 'Registro y seguimiento de solicitudes de soporte.',
                'is_active' => true,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}