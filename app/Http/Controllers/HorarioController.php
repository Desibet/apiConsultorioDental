<?php

namespace App\Http\Controllers;

use App\Http\Requests\HorarioRequest;
use App\Http\Resources\HorarioCollection;
use App\Http\Resources\HorarioResource;
use App\Http\Responses\ApiResponse;
use App\Models\Horario;
use Exception;
use Illuminate\Support\Facades\Log;

class HorarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            // FIELD ordena los días de la semana en su orden natural y no alfabético.
            $horarios = new HorarioCollection(
                Horario::orderByRaw("FIELD(dia, 'lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo')")
                    ->paginate(15)
            );
            return ApiResponse::success('Listado de horarios', 200, $horarios);
        } catch (Exception $e) {
            Log::error('Error al listar horarios', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de horarios', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HorarioRequest $request)
    {
        try {
            $horario = Horario::create($request->validated())->refresh();
            return ApiResponse::success('Horario creado correctamente', 201, new HorarioResource($horario));
        } catch (Exception $e) {
            Log::error('Error al crear horario', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear el horario', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Horario $horario)
    {
        try {
            return ApiResponse::success('Información del horario', 200, new HorarioResource($horario));
        } catch (Exception $e) {
            Log::error('Error al consultar horario', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el horario', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HorarioRequest $request, Horario $horario)
    {
        try {
            $horario->update($request->validated());
            return ApiResponse::success('Horario actualizado correctamente', 200, new HorarioResource($horario->refresh()));
        } catch (Exception $e) {
            Log::error('Error al actualizar horario', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar el horario', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Horario $horario)
    {
        try {
            $horario->delete();
            return ApiResponse::success('Horario eliminado correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar horario', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar el horario', 500);
        }
    }
}