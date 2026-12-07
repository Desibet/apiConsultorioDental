<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TratamientoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tratamientos')->insert([
            'nombre' => 'Limpieza dental',
            'descripcion' => 'Profilaxis y eliminación de sarro.',
            'duracion_minutos' => 45,
            'precio' => 450.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('tratamientos')->insert([
            'nombre' => 'Resina',
            'descripcion' => 'Restauración de una pieza con resina.',
            'duracion_minutos' => 60,
            'precio' => 800.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('tratamientos')->insert([
            'nombre' => 'Extracción simple',
            'descripcion' => null,
            'duracion_minutos' => 40,
            'precio' => 600.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('tratamientos')->insert([
            'nombre' => 'Blanqueamiento',
            'descripcion' => 'Blanqueamiento en consultorio.',
            'duracion_minutos' => 90,
            'precio' => 2500.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('tratamientos')->insert([
            'nombre' => 'Consulta de valoración',
            'descripcion' => 'Revisión general y diagnóstico.',
            'duracion_minutos' => 20,
            'precio' => 200.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}