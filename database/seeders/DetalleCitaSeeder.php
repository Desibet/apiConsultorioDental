<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DetalleCitaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('detalle_citas')->insert([
            'cita_id' => 1,
            'tratamiento_id' => 1,
            'precio' => 450.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('detalle_citas')->insert([
            'cita_id' => 2,
            'tratamiento_id' => 5,
            'precio' => 200.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('detalle_citas')->insert([
            'cita_id' => 2,
            'tratamiento_id' => 3,
            'precio' => 600.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('detalle_citas')->insert([
            'cita_id' => 3,
            'tratamiento_id' => 5,
            'precio' => 180.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('detalle_citas')->insert([
            'cita_id' => 3,
            'tratamiento_id' => 2,
            'precio' => 800.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        DB::table('detalle_citas')->insert([
            'cita_id' => 4,
            'tratamiento_id' => 4,
            'precio' => 2500.00,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }
}