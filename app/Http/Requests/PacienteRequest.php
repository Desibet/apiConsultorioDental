<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PacienteRequest extends FormRequest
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
            'nombre' => $regla.'|min:3|max:150',
            'telefono' => $regla.'|digits:10',
            'fecha_nacimiento' => $regla.'|date_format:Y-m-d|before:today',
            'correo' => 'nullable|email|max:150',
            // Relación uno a uno: la historia clínica viaja dentro del mismo cuerpo.
            'historia_clinica' => $regla.'|array',
            'historia_clinica.tipo_sangre' => 'required_with:historia_clinica|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'historia_clinica.alergias' => 'nullable|string|max:500',
            'historia_clinica.enfermedades' => 'nullable|string|max:500',
            'historia_clinica.observaciones' => 'nullable|string|max:1000'
        ];
    }
}
