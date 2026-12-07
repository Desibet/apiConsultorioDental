<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HistoriaClinicaResource extends JsonResource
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
            'tipo_sangre' => $this->tipo_sangre,
            'alergias' => $this->alergias,
            'enfermedades' => $this->enfermedades,
            'observaciones' => $this->observaciones,
        ]);
    }
}