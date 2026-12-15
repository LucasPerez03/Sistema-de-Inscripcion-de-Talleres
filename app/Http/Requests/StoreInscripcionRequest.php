<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreInscripcionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $taller = $this->route('taller');

        return [
            'nombre_alumno' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('inscripciones', 'email')->where('taller_id', $taller->id),
            ],
            'telefono' => ['nullable', 'string', 'max:50', 'regex:/^[0-9]+$/'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $taller = $this->route('taller');

                if ($taller && $taller->cupos_disponibles <= 0) {
                    $validator->errors()->add('cupo', 'Este taller no tiene cupos disponibles.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Este email ya se encuentra inscripto en este taller.',
            'telefono.regex' => 'El teléfono solo puede contener números.',
        ];
    }
}
