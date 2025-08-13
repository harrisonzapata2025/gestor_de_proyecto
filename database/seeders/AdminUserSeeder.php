<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Asegura que el rol 'admin' exista
        Role::firstOrCreate(['name' => 'admin']);

        // Crea o actualiza el usuario
        $user = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrador',
                'password' => 'admin123', // se encripta automáticamente por el mutador
                'status' => true,
            ]
        );

        // Asigna el rol
        $user->assignRole('admin');
    }
}