<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeDepartmentsSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'CONT' => 'Contabilidad',
            'ING' => 'Ingeniería',
            'COM' => 'Comercial',
            'LOG' => 'Logística',
            'CAL' => 'Aseguramiento de Calidad',
            'PROD' => 'Producción',
            'COMP' => 'Compras',
            'CTRL' => 'Contraloría',
            'MANT' => 'Mantenimiento',
            'SEH' => 'Seguridad e Higiene',
        ];

        DB::transaction(function () use ($departments) {
            foreach ($departments as $code => $name) {
                Department::firstOrCreate(
                    [
                        'name' => $name,
                    ],
                    [
                        'code' => $code,
                        'is_active' => true,
                    ]
                );
            }
        });
    }
}