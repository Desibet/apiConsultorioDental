<?php

namespace App\Http\Controllers;

use App\Http\Requests\CitaRequest;
use App\Http\Requests\EstadoCitaRequest;
use App\Http\Resources\CitaCollection;
use App\Http\Resources\CitaResource;
use App\Http\Responses\ApiResponse;
use App\Models\Cita;
use App\Models\Tratamiento;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CitaController extends Controller
{
    const RELACIONES = ['paciente', 'detalles.tratamiento'];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $citas = new CitaCollection(
                Cita::with(self::RELACIONES)->orderBy('fecha', 'desc')->orderBy('hora', 'desc')->paginate(15)
            );
            return ApiResponse::success('Listado de citas', 200, $citas);
        } catch (Exception $e) {
            Log::error('Error al listar citas', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener el listado de citas', 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CitaRequest $request)
    {
        try {
            $datos = $request->validated();
            $cita = DB::transaction(function () use ($datos) {
                $cita = Cita::create(Arr::except($datos, 'tratamientos') + ['estado' => Cita::PROGRAMADA]);
                // Cada tratamiento se guarda con el precio vigente en este momento.
                $precios = Tratamiento::whereIn('id', $datos['tratamientos'])->pluck('precio', 'id');
                $cita->tratamientos()->attach(
                    $precios->map(fn ($precio) => ['precio' => $precio])->all()
                );
                return $cita;
            });
            return ApiResponse::success('Cita agendada correctamente', 201, new CitaResource($cita->refresh()->load(self::RELACIONES)));
        } catch (Exception $e) {
            Log::error('Error al agendar cita', ['exception' => $e]);
            return ApiResponse::error('No se pudo agendar la cita', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cita $cita)
    {
        try {
            return ApiResponse::success('Información de la cita', 200, new CitaResource($cita->load(self::RELACIONES)));
        } catch (Exception $e) {
            Log::error('Error al consultar cita', ['exception' => $e]);
            return ApiResponse::error('No se pudo obtener la cita', 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CitaRequest $request, Cita $cita)
    {
        try {
            if ($cita->estado !== Cita::PROGRAMADA) {
                return ApiResponse::error('Solo se puede modificar una cita programada', 409);
            }
            $datos = $request->validated();
            DB::transaction(function () use ($cita, $datos) {
                $cita->update(Arr::except($datos, 'tratamientos'));
                if (isset($datos['tratamientos'])) {
                    // Los tratamientos que ya tenía la cita conservan su precio; los nuevos toman el vigente.
                    $actuales = $cita->detalles()->pluck('precio', 'tratamiento_id');
                    $vigentes = Tratamiento::whereIn('id', $datos['tratamientos'])->pluck('precio', 'id');
                    $cita->tratamientos()->sync(
                        $vigentes->map(fn ($precio, $id) => ['precio' => $actuales[$id] ?? $precio])->all()
                    );
                }
            });
            return ApiResponse::success('Cita actualizada correctamente', 200, new CitaResource($cita->refresh()->load(self::RELACIONES)));
        } catch (Exception $e) {
            Log::error('Error al actualizar cita', ['exception' => $e]);
            return ApiResponse::error('No se pudo actualizar la cita', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cita $cita)
    {
        try {
            if ($cita->estado === Cita::ATENDIDA) {
                return ApiResponse::error('No se puede eliminar una cita que ya fue atendida', 409);
            }
            // Los detalles de la cita se eliminan en cascada desde la base de datos.
            $cita->delete();
            return ApiResponse::success('Cita eliminada correctamente', 200);
        } catch (Exception $e) {
            Log::error('Error al eliminar cita', ['exception' => $e]);
            return ApiResponse::error('No se pudo eliminar la cita', 500);
        }
    }

    /**
     * Change the status of a scheduled appointment.
     */
    public function estado(EstadoCitaRequest $request, Cita $cita)
    {
        try {
            if ($cita->estado !== Cita::PROGRAMADA) {
                return ApiResponse::error('Solo se puede cambiar el estado de una cita programada', 409);
            }
            $cita->update(['estado' => $request->validated('estado')]);
            $mensaje = $cita->estado === Cita::ATENDIDA ? 'Cita marcada como atendida' : 'Cita cancelada';
            return ApiResponse::success($mensaje, 200, new CitaResource($cita->refresh()->load(self::RELACIONES)));
        } catch (Exception $e) {
            Log::error('Error al cambiar el estado de la cita', ['exception' => $e]);
            return ApiResponse::error('No se pudo cambiar el estado de la cita', 500);
        }
    }
}