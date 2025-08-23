<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Empleado;

class EmpleadoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $empleados = [
            [
                'cedula' => '9603411',
                'nombres' => 'Cristóbal',
                'apellidos' => 'Castillo',
                'cargo' => 'Especialista III',
                'extension' => '1234',
                'gerencia' => 'Tecnología',
                'unidad_adscripcion' => 'Infraestructura Tecnológica / Servicio al Usuario',
                'fecha_ingreso' => '2018-01-15',
                'sueldo_actual' => 2500.00,
                'email' => 'cristobal.castillo@empresa.com',
                'telefono' => '0412-1234567',
                'direccion' => 'Av. Principal, Caracas',
                'fecha_nacimiento' => '1985-03-20',
                'estado' => 'activo'
            ],
            [
                'cedula' => '12345678',
                'nombres' => 'María',
                'apellidos' => 'González',
                'cargo' => 'Coordinador',
                'extension' => '5678',
                'gerencia' => 'Recursos Humanos',
                'unidad_adscripcion' => 'Gestión de Personal',
                'fecha_ingreso' => '2019-06-10',
                'sueldo_actual' => 3000.00,
                'email' => 'maria.gonzalez@empresa.com',
                'telefono' => '0414-9876543',
                'direccion' => 'Calle Comercial, Valencia',
                'fecha_nacimiento' => '1988-07-15',
                'estado' => 'activo'
            ],
            [
                'cedula' => '87654321',
                'nombres' => 'Carlos',
                'apellidos' => 'Rodríguez',
                'cargo' => 'Especialista II',
                'extension' => '9012',
                'gerencia' => 'Tecnología',
                'unidad_adscripcion' => 'Desarrollo de Software',
                'fecha_ingreso' => '2020-03-22',
                'sueldo_actual' => 2200.00,
                'email' => 'carlos.rodriguez@empresa.com',
                'telefono' => '0426-5555555',
                'direccion' => 'Urbanización Los Rosales, Maracay',
                'fecha_nacimiento' => '1990-11-08',
                'estado' => 'activo'
            ],
            [
                'cedula' => '11223344',
                'nombres' => 'Ana',
                'apellidos' => 'Martínez',
                'cargo' => 'Analista',
                'extension' => '3456',
                'gerencia' => 'Finanzas',
                'unidad_adscripcion' => 'Contabilidad',
                'fecha_ingreso' => '2021-01-05',
                'sueldo_actual' => 2000.00,
                'email' => 'ana.martinez@empresa.com',
                'telefono' => '0416-7777777',
                'direccion' => 'Residencial El Paraíso, Barquisimeto',
                'fecha_nacimiento' => '1992-04-12',
                'estado' => 'activo'
            ],
            [
                'cedula' => '55667788',
                'nombres' => 'Luis',
                'apellidos' => 'Pérez',
                'cargo' => 'Especialista I',
                'extension' => '7890',
                'gerencia' => 'Operaciones',
                'unidad_adscripcion' => 'Logística',
                'fecha_ingreso' => '2022-08-15',
                'sueldo_actual' => 1800.00,
                'email' => 'luis.perez@empresa.com',
                'telefono' => '0424-3333333',
                'direccion' => 'Sector La Viña, Mérida',
                'fecha_nacimiento' => '1995-09-25',
                'estado' => 'activo'
            ]
        ];

        foreach ($empleados as $empleado) {
            Empleado::create($empleado);
        }
    }
}
