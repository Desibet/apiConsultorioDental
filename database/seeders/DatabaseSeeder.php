<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(HorarioSeeder::class);
        $this->call(PacienteSeeder::class);
        $this->call(HistoriaClinicaSeeder::class);
        $this->call(TratamientoSeeder::class);
        $this->call(CitaSeeder::class);
        $this->call(DetalleCitaSeeder::class);
    }
}