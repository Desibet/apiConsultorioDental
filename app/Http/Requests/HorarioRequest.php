<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HorarioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $regla = $this->isMethod('POST') ? 'required' : 'sometimes|required';

        return [
            'dia' => [$regla, 'in:lunes,martes,miercoles,jueves,viernes,sabado,domingo',
                Rule::unique('horarios', 'dia')->ignore($this->route('horario'))],
            'hora_apertura' => $regla.'|date_format:H:i',
            'hora_cierre' => $regla.'|date_format:H:i|after:hora_apertura'
        ];
    }

    /**
     * Get the custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'dia.unique' => 'Ese día ya tiene un horario registrado.',
            'hora_cierre.after' => 'La hora de cierre debe ser posterior a la de apertura.'
        ];
    }
}
