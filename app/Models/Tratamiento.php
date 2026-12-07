<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tratamiento extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'duracion_minutos',
        'precio'
    ];

    protected $casts = [
        'precio' => 'decimal:2'
    ];

    // Muchos a muchos: un tratamiento aparece en muchas citas.
    public function citas()
    {
        return $this->belongsToMany(Cita::class, 'detalle_citas')
            ->using(DetalleCita::class)
            ->withPivot('id', 'precio')
            ->withTimestamps();
    }
}