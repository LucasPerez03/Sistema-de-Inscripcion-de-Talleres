<?php

namespace App\Http\Requests;

use App\Models\Taller;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreTallerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'docente_id' => ['required', 'exists:docentes,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'categoria' => ['required', 'string', 'max:255'],
            'dia_semana' => ['required', 'in:Lunes,Martes,Miércoles,Jueves,Viernes,Sábado'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'duracion_minutos' => ['required', 'integer', 'in:30,60,90'],
            'cupo' => ['required', 'integer', 'min:1', 'max:30'],
            'precio' => ['required', 'numeric', 'min:10000'],
            'fecha_inicio' => ['required', 'date'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nombre' => $this->capitalizeFirstLetter($this->input('nombre')),
            'categoria' => $this->capitalizeFirstLetter($this->input('categoria')),
        ]);
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny([
                    'docente_id',
                    'dia_semana',
                    'hora_inicio',
                    'duracion_minutos',
                ])) {
                    return;
                }

                if ($this->hasScheduleConflict()) {
                    $validator->errors()->add(
                        'hora_inicio',
                        'El docente ya tiene un taller programado en ese horario.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'precio.min' => 'El precio debe ser de al menos $10.000.',
        ];
    }

    private function hasScheduleConflict(): bool
    {
        $start = strtotime($this->input('hora_inicio'));
        $duration = (int) $this->input('duracion_minutos');
        $end = $start + ($duration * 60);

        return Taller::where('docente_id', $this->input('docente_id'))
            ->where('dia_semana', $this->input('dia_semana'))
            ->get(['hora_inicio', 'duracion_minutos'])
            ->contains(function (Taller $taller) use ($start, $end): bool {
                $existingStart = strtotime($taller->hora_inicio);
                $existingEnd = $existingStart + ((int) $taller->duracion_minutos * 60);

                return $start < $existingEnd && $end > $existingStart;
            });
    }

    private function capitalizeFirstLetter(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        if ($value === '') {
            return $value;
        }

        $firstCharacter = mb_strtoupper(mb_substr($value, 0, 1));

        return $firstCharacter.mb_substr($value, 1);
    }
}
