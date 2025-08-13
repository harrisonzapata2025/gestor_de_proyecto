<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear roles y permisos primero
        $this->call(RoleSeeder::class);

        // 2. Crear parámetros del sistema
        $this->call(ParametrosSeeder::class);

        // 3. Crear usuarios de prueba con roles
        $this->createUserWithRole('Administrador', 'admin@system.com', 'password123', 'admin');
        $this->createUserWithRole('Gerente General', 'gerente@system.com', 'password123', 'gerente');
        $this->createUserWithRole('Especialista TI', 'especialista@system.com', 'password123', 'especialista');

        // 4. Otros usuarios de prueba (opcional)
        // User::factory(10)->create();
    }

    private function createUserWithRole(string $name, string $email, string $password, string $roleName): void
    {
        $role = Role::firstOrCreate(['name' => $roleName]);

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        if (!$user->hasRole($roleName)) {
            $user->assignRole($roleName);
        }
    }
}