<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CitaRequest extends FormRequest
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
        $crear = $this->isMethod('POST');

        return [
            'paciente_id' => ($crear ? 'required' : 'sometimes|required').'|integer|exists:pacientes,id',
            'fecha' => 'required|date_format:Y-m-d'.($crear ? '|after_or_equal:today' : ''),
            // No puede haber dos citas activas en la misma fecha y hora (las canceladas no cuentan).
            'hora' => [
                'required',
                'date_format:H:i',
                Rule::unique('citas', 'hora')
                    ->where('fecha', $this->input('fecha'))
                    ->where(fn ($query) => $query->where('estado', '!=', 'cancelada'))
                    ->ignore($this->route('cita'))
            ],
            'motivo' => 'nullable|string|max:255',
            'tratamientos' => ($crear ? 'required' : 'sometimes|required').'|array|min:1',
            'tratamientos.*' => 'integer|distinct|exists:tratamientos,id'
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
            'fecha.after_or_equal' => 'La cita no puede agendarse en una fecha pasada.',
            'hora.unique' => 'Ya hay una cita agendada en esa fecha y hora.'
        ];
    }
}
