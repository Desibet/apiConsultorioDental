<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('citas')->insert([
            'paciente_id' => 1,
            'fecha' => '2026-12-02',
            'hora' => '10:00',
            'estado' => 'programada',
            'motivo' => 'Limpieza semestral',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('citas')->insert([
            'paciente_id' => 2,
            'fecha' => '2026-12-02',
            'hora' => '11:00',
            'estado' => 'programada',
            'motivo' => 'Dolor en muela inferior',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('citas')->insert([
            'paciente_id' => 1,
            'fecha' => '2026-11-10',
            'hora' => '09:30',
            'estado' => 'atendida',
            'motivo' => 'Revisión',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('citas')->insert([
            'paciente_id' => 3,
            'fecha' => '2026-11-12',
            'hora' => '16:00',
            'estado' => 'cancelada',
            'motivo' => null,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}