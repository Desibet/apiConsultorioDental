<?php

use App\Http\Controllers\CitaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\TratamientoController;
use Illuminate\Support\Facades\Route;

Route::apiResource('/horario', HorarioController::class);
Route::apiResource('/paciente', PacienteController::class);
Route::apiResource('/tratamiento', TratamientoController::class);
// Laravel singulariza en inglés: sin parameters() el parámetro se llamaría {citum}.
Route::apiResource('/cita', CitaController::class)->parameters(['cita' => 'cita']);
Route::post('cita/{cita}/estado', [CitaController::class, 'estado']);