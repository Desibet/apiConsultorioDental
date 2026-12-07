<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $fillable = [
        'nombre',
        'telefono',
        'fecha_nacimiento',
        'correo'
    ];

    // Uno a uno: cada paciente tiene una sola historia clínica.
    public function historiaClinica()
    {
        return $this->hasOne(HistoriaClinica::class);
    }

    // Uno a muchos: un paciente agenda muchas citas.
    public function citas()
    {
        return $this->hasMany(Cita::class);
    }
}