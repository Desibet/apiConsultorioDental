<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class DetalleCita extends Pivot
{
    protected $table = 'detalle_citas';

    public $incrementing = true;

    protected $fillable = [
        'cita_id',
        'tratamiento_id',
        'precio'
    ];

    protected $casts = [
        'precio' => 'decimal:2'
    ];

    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }

    public function tratamiento()
    {
        return $this->belongsTo(Tratamiento::class);
    }
}