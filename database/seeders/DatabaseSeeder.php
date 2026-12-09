<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Ejecuta los datos iniciales del sistema.
     */
    public function run(): void
    {
            $this->call([
            RoleSeeder::class,
            DepartmentSeeder::class,
            EquipmentCategorySeeder::class,
            TicketCategorySeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}