<?php

namespace App\Http\Controllers;

use App\Http\Requests\PacienteRequest;
use App\Http\Resources\PacienteCollection;
use App\Http\Resources\PacienteResource;
use App\Http\Responses\ApiResponse;
use App\Models\Paciente;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $pacientes = new PacienteCollection(
                Paciente::with('historiaClinica')->withCount('citas')->orderBy('nombre', 'asc')->paginate(15)
            );
            return ApiResponse::success('Listado de pacientes', 200, $pacientes);
        } catch (Exception $e) {
            Log::error('Error al listar pacientes', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de pacientes', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PacienteRequest $request)
    {
        try {
            $datos = $request->validated();
            // El paciente y su historia clínica se guardan juntos: si uno falla, no se guarda ninguno.
            $paciente = DB::transaction(function () use ($datos) {
                $paciente = Paciente::create(Arr::except($datos, 'historia_clinica'));
                $paciente->historiaClinica()->create($datos['historia_clinica']);
                return $paciente;
            });
            return ApiResponse::success('Paciente creado correctamente', 201,
                new PacienteResource($paciente->refresh()->load('historiaClinica')->loadCount('citas')));
        } catch (Exception $e) {
            Log::error('Error al crear paciente', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear el paciente', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Paciente $paciente)
    {
        try {
            $paciente->load(['historiaClinica', 'citas'])->loadCount('citas');
            return ApiResponse::success('Información del paciente', 200, new PacienteResource($paciente));
        } catch (Exception $e) {
            Log::error('Error al consultar paciente', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el paciente', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PacienteRequest $request, Paciente $paciente)
    {
        try {
            $datos = $request->validated();
            DB::transaction(function () use ($paciente, $datos) {
                $paciente->update(Arr::except($datos, 'historia_clinica'));
                if (isset($datos['historia_clinica'])) {
                    // Actualiza la historia existente o la crea si todavía no existe.
                    $paciente->historiaClinica()->updateOrCreate([], $datos['historia_clinica']);
                }
            });
            return ApiResponse::success('Paciente actualizado correctamente', 200,
                new PacienteResource($paciente->refresh()->load('historiaClinica')->loadCount('citas')));
        } catch (Exception $e) {
            Log::error('Error al actualizar paciente', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar el paciente', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Paciente $paciente)
    {
        try {
            if ($paciente->citas()->exists()) {
                return ApiResponse::error('No se puede eliminar un paciente con citas registradas', 409);
            }
            // La historia clínica se elimina en cascada desde la base de datos.
            $paciente->delete();
            return ApiResponse::success('Paciente eliminado correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar paciente', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar el paciente', 500);
        }
    }
}