<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HistoriaClinicaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('historias_clinicas')->insert([
            'paciente_id' => 1,
            'tipo_sangre' => 'O+',
            'alergias' => 'Penicilina',
            'enfermedades' => null,
            'observaciones' => 'Sensibilidad dental en molares.',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('historias_clinicas')->insert([
            'paciente_id' => 2,
            'tipo_sangre' => 'A+',
            'alergias' => null,
            'enfermedades' => 'Diabetes tipo 2',
            'observaciones' => 'Revisar glucosa antes de extracciones.',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('historias_clinicas')->insert([
            'paciente_id' => 3,
            'tipo_sangre' => 'B-',
            'alergias' => 'Látex',
            'enfermedades' => null,
            'observaciones' => null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}