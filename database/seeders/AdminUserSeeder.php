<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_PASSWORD');

        if (empty($password)) {
            throw new RuntimeException(
                'Debes configurar ADMIN_PASSWORD en el archivo .env.'
            );
        }

        $adminRole = Role::where('slug', 'administrador')
            ->firstOrFail();

        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL')],
            [
                'name' => env('ADMIN_NAME'),
                'role_id' => $adminRole->id,
                'employee_id' => null,
                'password' => Hash::make($password),
                'is_active' => true,
            ]
        );
    }
}