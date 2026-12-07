<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriaClinica extends Model
{
    // Laravel pluraliza en inglés (historia_clinicas); por eso se indica la tabla.
    protected $table = 'historias_clinicas';

    protected $fillable = [
        'paciente_id',
        'tipo_sangre',
        'alergias',
        'enfermedades',
        'observaciones'
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }
}