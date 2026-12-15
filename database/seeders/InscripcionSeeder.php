<?php

namespace Database\Seeders;

use App\Models\Inscripcion;
use App\Models\Taller;
use Illuminate\Database\Seeder;

class InscripcionSeeder extends Seeder
{
    public function run(): void
    {
        $talleres = Taller::all();

        // 1. Primer taller: COMPLETO (sin cupo disponible)
        $tallerLleno = $talleres->first();
        $this->crearInscripcionesUnicas($tallerLleno, $tallerLleno->cupo);

        // 2. Segundo taller: VACÍO (0 inscriptos) -> lo salteamos

        // 3. Resto de talleres: entre 4 y (cupo - 1) inscriptos para superar 60 en total
        $talleres->slice(2)->each(function (Taller $taller) {
            $maximo = max(1, $taller->cupo - 1);
            $cantidad = min($maximo, fake()->numberBetween(4, 7));
            $this->crearInscripcionesUnicas($taller, $cantidad);
        });
    }

    private function crearInscripcionesUnicas(Taller $taller, int $cantidad): void
    {
        $emailsUsados = [];

        for ($i = 0; $i < $cantidad; $i++) {
            do {
                $email = fake()->safeEmail();
            } while (in_array($email, $emailsUsados, true));

            $emailsUsados[] = $email;

            Inscripcion::factory()->create([
                'taller_id' => $taller->id,
                'email' => $email,
            ]);
        }
    }
}