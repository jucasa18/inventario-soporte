<?php

namespace Database\Seeders;

use App\Models\EquipmentCategory;
use Illuminate\Database\Seeder;

class EquipmentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Computadoras de escritorio',
                'description' => 'Equipos de cómputo de escritorio.',
                'is_active' => true,
            ],
            [
                'name' => 'Laptops',
                'description' => 'Computadoras portátiles.',
                'is_active' => true,
            ],
            [
                'name' => 'Monitores',
                'description' => 'Pantallas y monitores.',
                'is_active' => true,
            ],
            [
                'name' => 'Impresoras',
                'description' => 'Impresoras y equipos multifuncionales.',
                'is_active' => true,
            ],
            [
                'name' => 'Servidores',
                'description' => 'Servidores físicos y equipos de infraestructura.',
                'is_active' => true,
            ],
            [
                'name' => 'Redes',
                'description' => 'Switches, routers y puntos de acceso.',
                'is_active' => true,
            ],
            [
                'name' => 'Periféricos',
                'description' => 'Teclados, ratones, cámaras y accesorios.',
                'is_active' => true,
            ],
            [
                'name' => 'Telefonía',
                'description' => 'Teléfonos y dispositivos de comunicación.',
                'is_active' => true,
            ],
            [
                'name' => 'Otros',
                'description' => 'Otros activos tecnológicos.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            EquipmentCategory::updateOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}