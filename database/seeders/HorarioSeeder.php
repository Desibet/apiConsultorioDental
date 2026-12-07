<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HorarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // De lunes a viernes el consultorio abre de 9:00 a 19:00.
        foreach (['lunes', 'martes', 'miercoles', 'jueves', 'viernes'] as $dia) {
            DB::table('horarios')->insert([
                'dia' => $dia,
                'hora_apertura' => '09:00',
                'hora_cierre' => '19:00',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }

        DB::table('horarios')->insert([
            'dia' => 'sabado',
            'hora_apertura' => '09:00',
            'hora_cierre' => '14:00',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}