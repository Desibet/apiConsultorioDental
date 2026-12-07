<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    const PROGRAMADA = 'programada';
    const ATENDIDA = 'atendida';
    const CANCELADA = 'cancelada';

    protected $fillable = [
        'paciente_id',
        'fecha',
        'hora',
        'estado',
        'motivo'
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    // Muchos a muchos: una cita incluye uno o varios tratamientos.
    public function tratamientos()
    {
        return $this->belongsToMany(Tratamiento::class, 'detalle_citas')
            ->using(DetalleCita::class)
            ->withPivot('id', 'precio')
            ->withTimestamps();
    }

    public function detalles()
    {
        return $this->hasMany(DetalleCita::class);
    }

    // Suma de los precios guardados en la tabla intermedia.
    public function getTotalAttribute()
    {
        return number_format((float) $this->detalles->sum('precio'), 2, '.', '');
    }
}