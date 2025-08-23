<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Personal;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Usuario Administrador
        User::create([
            'name' => 'Administrador del Sistema',
            'email' => 'admin@empresa.com',
            'password' => Hash::make('password'),
            'rol' => 'admin',
        ]);

        // Usuario Coordinador
        User::create([
            'name' => 'Ana María González',
            'email' => 'ana.gonzalez@empresa.com',
            'password' => Hash::make('password'),
            'rol' => 'coordinador',
            'personal_id' => Personal::where('email', 'ana.gonzalez@empresa.com')->first()->id,
        ]);

        // Usuario Coordinador
        User::create([
            'name' => 'Carlos Alberto Martínez',
            'email' => 'carlos.martinez@empresa.com',
            'password' => Hash::make('password'),
            'rol' => 'coordinador',
            'personal_id' => Personal::where('email', 'carlos.martinez@empresa.com')->first()->id,
        ]);

        // Usuarios Especialistas
        User::create([
            'name' => 'Cristóbal Castillo',
            'email' => 'cristobal.castillo@empresa.com',
            'password' => Hash::make('password'),
            'rol' => 'especialista',
            'personal_id' => Personal::where('email', 'cristobal.castillo@empresa.com')->first()->id,
        ]);

        User::create([
            'name' => 'Luis Carlos Rodríguez',
            'email' => 'luis.rodriguez@empresa.com',
            'password' => Hash::make('password'),
            'rol' => 'especialista',
            'personal_id' => Personal::where('email', 'luis.rodriguez@empresa.com')->first()->id,
        ]);

        User::create([
            'name' => 'María Elena Pérez',
            'email' => 'maria.perez@empresa.com',
            'password' => Hash::make('password'),
            'rol' => 'especialista',
            'personal_id' => Personal::where('email', 'maria.perez@empresa.com')->first()->id,
        ]);
    }
}