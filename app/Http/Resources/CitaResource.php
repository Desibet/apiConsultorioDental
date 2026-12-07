<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CitaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return ([
            'id' => $this->id,
            'paciente_id' => $this->paciente_id,
            'paciente' => new PacienteResource($this->whenLoaded('paciente')),
            'fecha' => $this->fecha,
            'hora' => substr($this->hora, 0, 5),
            'estado' => $this->estado,
            'motivo' => $this->motivo,
            'detalles' => new DetalleCitaCollection($this->whenLoaded('detalles')),
            'total' => $this->whenLoaded('detalles', fn () => $this->total),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);
    }
}