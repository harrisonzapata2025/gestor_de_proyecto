<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Personal;

class PersonalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $personal = [
            [
                'apellidos' => 'Castillo',
                'nombres' => 'Cristóbal',
                'cedula' => '9603411',
                'cargo' => 'Especialista III',
                'extension' => '1234',
                'gerencia' => 'Tecnologia',
                'unidad_adscripcion' => 'Infraestructura Tecnologica \Servicio al Usuario',
                'fecha_ingreso' => '2018-01-15',
                'sueldo_actual' => 2500.00,
                'estado_civil' => 'Casado',
                'fecha_nacimiento' => '1985-03-20',
                'direccion' => 'Av. Principal #123, Caracas',
                'telefono' => '0212-555-0123',
                'email' => 'cristobal.castillo@empresa.com',
                'emergencia_contacto' => 'María Castillo',
                'emergencia_telefono' => '0414-555-0123',
                'tipo_sangre' => 'O+',
                'observaciones' => 'Empleado destacado en el área de infraestructura tecnológica.',
            ],
            [
                'apellidos' => 'González',
                'nombres' => 'Ana María',
                'cedula' => '12345678',
                'cargo' => 'Coordinador de Sistemas',
                'extension' => '5678',
                'gerencia' => 'Tecnologia',
                'unidad_adscripcion' => 'Desarrollo de Software',
                'fecha_ingreso' => '2019-06-10',
                'sueldo_actual' => 3200.00,
                'estado_civil' => 'Soltera',
                'fecha_nacimiento' => '1990-08-15',
                'direccion' => 'Calle Los Rosales #45, Caracas',
                'telefono' => '0212-555-0456',
                'email' => 'ana.gonzalez@empresa.com',
                'emergencia_contacto' => 'Carlos González',
                'emergencia_telefono' => '0416-555-0456',
                'tipo_sangre' => 'A+',
                'observaciones' => 'Coordinadora del equipo de desarrollo de software.',
            ],
            [
                'apellidos' => 'Rodríguez',
                'nombres' => 'Luis Carlos',
                'cedula' => '87654321',
                'cargo' => 'Especialista II',
                'extension' => '9012',
                'gerencia' => 'Tecnologia',
                'unidad_adscripcion' => 'Soporte Técnico',
                'fecha_ingreso' => '2020-03-22',
                'sueldo_actual' => 2200.00,
                'estado_civil' => 'Casado',
                'fecha_nacimiento' => '1988-12-05',
                'direccion' => 'Urbanización El Bosque #78, Caracas',
                'telefono' => '0212-555-0789',
                'email' => 'luis.rodriguez@empresa.com',
                'emergencia_contacto' => 'Carmen Rodríguez',
                'emergencia_telefono' => '0424-555-0789',
                'tipo_sangre' => 'B+',
                'observaciones' => 'Especialista en soporte técnico y mantenimiento de equipos.',
            ],
            [
                'apellidos' => 'Pérez',
                'nombres' => 'María Elena',
                'cedula' => '11223344',
                'cargo' => 'Especialista I',
                'extension' => '3456',
                'gerencia' => 'Tecnologia',
                'unidad_adscripcion' => 'Redes y Comunicaciones',
                'fecha_ingreso' => '2021-09-15',
                'sueldo_actual' => 2000.00,
                'estado_civil' => 'Soltera',
                'fecha_nacimiento' => '1992-04-18',
                'direccion' => 'Avenida Libertador #234, Caracas',
                'telefono' => '0212-555-0234',
                'email' => 'maria.perez@empresa.com',
                'emergencia_contacto' => 'José Pérez',
                'emergencia_telefono' => '0412-555-0234',
                'tipo_sangre' => 'AB+',
                'observaciones' => 'Especialista en redes y comunicaciones.',
            ],
            [
                'apellidos' => 'Martínez',
                'nombres' => 'Carlos Alberto',
                'cedula' => '55667788',
                'cargo' => 'Coordinador de Infraestructura',
                'extension' => '7890',
                'gerencia' => 'Tecnologia',
                'unidad_adscripcion' => 'Infraestructura Tecnologica \Servicio al Usuario',
                'fecha_ingreso' => '2017-11-08',
                'sueldo_actual' => 3500.00,
                'estado_civil' => 'Casado',
                'fecha_nacimiento' => '1983-07-12',
                'direccion' => 'Calle Principal #567, Caracas',
                'telefono' => '0212-555-0567',
                'email' => 'carlos.martinez@empresa.com',
                'emergencia_contacto' => 'Rosa Martínez',
                'emergencia_telefono' => '0426-555-0567',
                'tipo_sangre' => 'O-',
                'observaciones' => 'Coordinador de infraestructura tecnológica con amplia experiencia.',
            ],
        ];

        foreach ($personal as $persona) {
            Personal::create($persona);
        }
    }
}