<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PacienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pacientes')->insert([
            'nombre' => 'María López Jiménez',
            'telefono' => '9711234567',
            'fecha_nacimiento' => '1990-05-12',
            'correo' => 'maria.lopez@correo.com',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('pacientes')->insert([
            'nombre' => 'José Antonio Ruiz Peña',
            'telefono' => '9717654321',
            'fecha_nacimiento' => '1985-11-03',
            'correo' => null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('pacientes')->insert([
            'nombre' => 'Sofía Núñez Castillo',
            'telefono' => '9715558899',
            'fecha_nacimiento' => '2012-02-27',
            'correo' => 'sofia.nunez@correo.com',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}