<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PacienteResource extends JsonResource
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
            'nombre' => $this->nombre,
            'telefono' => $this->telefono,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'correo' => $this->correo,
            'historia_clinica' => new HistoriaClinicaResource($this->whenLoaded('historiaClinica')),
            'citas_count' => $this->whenCounted('citas'),
            'citas' => CitaResource::collection($this->whenLoaded('citas')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);
    }
}