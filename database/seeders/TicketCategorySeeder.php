<?php

namespace Database\Seeders;

use App\Models\TicketCategory;
use Illuminate\Database\Seeder;

class TicketCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Hardware',
                'description' => 'Problemas físicos con computadoras y componentes.',
                'response_time_hours' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Software',
                'description' => 'Errores de aplicaciones y programas.',
                'response_time_hours' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Redes e Internet',
                'description' => 'Problemas de conectividad y acceso a la red.',
                'response_time_hours' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Impresoras',
                'description' => 'Problemas de impresión y configuración.',
                'response_time_hours' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Correo electrónico',
                'description' => 'Problemas de envío, recepción y configuración.',
                'response_time_hours' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Accesos y permisos',
                'description' => 'Solicitudes de cuentas, accesos y permisos.',
                'response_time_hours' => 8,
                'is_active' => true,
            ],
            [
                'name' => 'Mantenimiento',
                'description' => 'Solicitudes de mantenimiento preventivo y correctivo.',
                'response_time_hours' => 24,
                'is_active' => true,
            ],
            [
                'name' => 'Otros',
                'description' => 'Solicitudes que no corresponden a otra categoría.',
                'response_time_hours' => 24,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            TicketCategory::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}