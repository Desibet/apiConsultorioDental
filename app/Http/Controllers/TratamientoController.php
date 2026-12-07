<?php

namespace App\Http\Controllers;

use App\Http\Requests\TratamientoRequest;
use App\Http\Resources\TratamientoCollection;
use App\Http\Resources\TratamientoResource;
use App\Http\Responses\ApiResponse;
use App\Models\Tratamiento;
use Exception;
use Illuminate\Support\Facades\Log;

class TratamientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $tratamientos = new TratamientoCollection(Tratamiento::orderBy('nombre', 'asc')->paginate(15));
            return ApiResponse::success('Listado de tratamientos', 200, $tratamientos);
        } catch (Exception $e) {
            Log::error('Error al listar tratamientos', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de tratamientos', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TratamientoRequest $request)
    {
        try {
            $tratamiento = Tratamiento::create($request->validated())->refresh();
            return ApiResponse::success('Tratamiento creado correctamente', 201, new TratamientoResource($tratamiento));
        } catch (Exception $e) {
            Log::error('Error al crear tratamiento', ['exception' => $e]);
            return ApiResponse::error('No se pudo crear el tratamiento', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Tratamiento $tratamiento)
    {
        try {
            return ApiResponse::success('Información del tratamiento', 200, new TratamientoResource($tratamiento));
        } catch (Exception $e) {
            Log::error('Error al consultar tratamiento', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el tratamiento', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TratamientoRequest $request, Tratamiento $tratamiento)
    {
        try {
            // Cambiar el precio no altera las citas ya agendadas: cada cita guarda su propio precio.
            $tratamiento->update($request->validated());
            return ApiResponse::success('Tratamiento actualizado correctamente', 200, new TratamientoResource($tratamiento->refresh()));
        } catch (Exception $e) {
            Log::error('Error al actualizar tratamiento', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar el tratamiento', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tratamiento $tratamiento)
    {
        try {
            if ($tratamiento->citas()->exists()) {
                return ApiResponse::error('No se puede eliminar un tratamiento usado en citas', 409);
            }
            $tratamiento->delete();
            return ApiResponse::success('Tratamiento eliminado correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar tratamiento', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar el tratamiento', 500);
        }
    }
}