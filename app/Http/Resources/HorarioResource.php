<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HorarioResource extends JsonResource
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
            'dia' => $this->dia,
            // MySQL guarda la hora como HH:MM:SS; la aplicación usa HH:MM.
            'hora_apertura' => substr($this->hora_apertura, 0, 5),
            'hora_cierre' => substr($this->hora_cierre, 0, 5),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);
    }
}