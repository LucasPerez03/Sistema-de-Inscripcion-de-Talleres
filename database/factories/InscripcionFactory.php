<?php

namespace Database\Factories;

use App\Models\Taller;
use Illuminate\Database\Eloquent\Factories\Factory;

class InscripcionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'taller_id' => Taller::inRandomOrder()->value('id') ?? Taller::factory(),
            'nombre_alumno' => fake()->name(),
            'email' => fake()->safeEmail(),
            'telefono' => fake()->optional(0.8)->numerify('11-####-####'),
        ];
    }
}