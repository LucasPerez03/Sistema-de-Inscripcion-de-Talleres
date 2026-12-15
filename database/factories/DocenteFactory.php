<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DocenteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nombre' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'especialidad' => fake()->randomElement([
                'Artes plásticas',
                'Música',
                'Fotografía',
                'Artes escénicas',
                'Literatura',
            ]),
        ];
    }
}
