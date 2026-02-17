<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ParametrosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $items = [
            // Grupo: Ambientes
            ['grupo' => 'Ambiente', 'valor' => 'Producción', 'descripcion' => 'Sistema en vivo',       'activo' => true],
            ['grupo' => 'Ambiente', 'valor' => 'Desarrollo', 'descripcion' => 'Entorno de pruebas',  'activo' => true],
            ['grupo' => 'Ambiente', 'valor' => 'IBS',         'descripcion' => 'Entorno IBS',        'activo' => true],

            // Grupo: Prioridades
            ['grupo' => 'Prioridad', 'valor' => 'Alta',    'descripcion' => 'Atención inmediata', 'activo' => true],
            ['grupo' => 'Prioridad', 'valor' => 'Media',   'descripcion' => 'Nivel medio',        'activo' => true],
            ['grupo' => 'Prioridad', 'valor' => 'Baja',    'descripcion' => 'Puede esperar',      'activo' => true],

            // Grupo: Líderes de proyecto
            ['grupo' => 'Líder', 'valor' => 'Karla Burgos',   'descripcion' => 'PM principal',      'activo' => true],
            ['grupo' => 'Líder', 'valor' => 'Luis Pérez',     'descripcion' => 'Coordinador backend','activo' => true],
            ['grupo' => 'Líder', 'valor' => 'María González', 'descripcion' => 'Coordinadora QA',    'activo' => true],

            // Grupo: Responsables
            ['grupo' => 'Responsable', 'valor' => 'Ana Torres',    'descripcion' => null, 'activo' => true],
            ['grupo' => 'Responsable', 'valor' => 'Carlos Méndez', 'descripcion' => null, 'activo' => true],
        ];

        foreach ($items as $item) {
            DB::table('parametros')->insert(array_merge($item, [
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }
}