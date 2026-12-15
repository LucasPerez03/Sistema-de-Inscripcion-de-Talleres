<?php

namespace Database\Factories;

use App\Models\Docente;
use Illuminate\Database\Eloquent\Factories\Factory;

class TallerFactory extends Factory
{
    public function definition(): array
    {
        $categorias = [
            'Artes plásticas' => ['Cerámica inicial', 'Pintura al óleo', 'Dibujo botánico', 'Escultura en arcilla'],
            'Música' => ['Guitarra criolla', 'Canto grupal', 'Percusión latinoamericana', 'Piano inicial'],
            'Fotografía' => ['Fotografía analógica', 'Retrato con luz natural', 'Fotografía urbana', 'Edición digital'],
            'Artes escénicas' => ['Teatro improvisación', 'Expresión corporal', 'Stand-up inicial', 'Danza contemporánea'],
        ];

        $categoria = fake()->randomElement(array_keys($categorias));
        $nombre = fake()->randomElement($categorias[$categoria]);

        return [
            'docente_id' => Docente::inRandomOrder()->value('id') ?? Docente::factory(),
            'nombre' => $nombre,
            'descripcion' => fake()->paragraph(2),
            'categoria' => $categoria,
            'dia_semana' => fake()->randomElement(['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']),
            'hora_inicio' => fake()->randomElement(['09:00:00', '11:00:00', '14:00:00', '16:30:00', '18:00:00', '19:30:00']),
            'duracion_minutos' => fake()->randomElement([30, 60, 90]),
            'cupo' => fake()->numberBetween(8, 25),
            'precio' => fake()->randomElement([12000, 15000, 18500, 22000, 25000, 30000]),
            'fecha_inicio' => fake()->dateTimeBetween('+1 week', '+2 months')->format('Y-m-d'),
        ];
    }
}
