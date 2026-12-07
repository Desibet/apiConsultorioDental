<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TratamientoRequest extends FormRequest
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
            'nombre' => [$regla, 'min:3', 'max:100', Rule::unique('tratamientos', 'nombre')->ignore($this->route('tratamiento'))],
            'descripcion' => 'nullable|string|max:255',
            'duracion_minutos' => $regla.'|integer|min:10|max:240',
            'precio' => $regla.'|numeric|min:0|max:99999.99'
        ];
    }
}
