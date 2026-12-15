<?php

namespace Tests\Feature;

use App\Models\Docente;
use App\Models\Taller;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TallerFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_listado_publico_de_talleres_responde_200(): void
    {
        Taller::factory()->count(3)->create();

        $response = $this->get(route('talleres.publico'));

        $response->assertStatus(200);
    }

    public function test_alta_de_taller_valido_desde_la_web_lo_guarda_en_bd(): void
    {
        $docente = Docente::factory()->create();

        $datos = [
            'docente_id' => $docente->id,
            'nombre' => 'Cerámica Inicial',
            'descripcion' => 'Taller práctico de cerámica.',
            'categoria' => 'Artes plásticas',
            'dia_semana' => 'Martes',
            'hora_inicio' => '18:00',
            'duracion_minutos' => 90,
            'cupo' => 15,
            'precio' => 20000,
            'fecha_inicio' => '2026-12-20',
        ];

        $response = $this->post(route('talleres.store'), $datos);

        $response->assertRedirect(route('talleres.index'));
        $this->assertDatabaseHas('talleres', [
            'nombre' => 'Cerámica Inicial',
            'docente_id' => $docente->id,
        ]);
    }

    public function test_api_get_talleres_responde_200(): void
    {
        Taller::factory()->count(3)->create();

        $response = $this->getJson('/api/talleres');

        $response->assertStatus(200)
            ->assertJsonCount(3);
    }

    public function test_api_get_taller_inexistente_responde_404(): void
    {
        $response = $this->getJson('/api/talleres/99999');

        $response->assertStatus(404);
    }

    public function test_api_post_taller_con_datos_validos_responde_201(): void
    {
        $docente = Docente::factory()->create();

        $datos = [
            'docente_id' => $docente->id,
            'nombre' => 'Fotografía Urbana',
            'descripcion' => 'Recorridos fotográficos por la ciudad.',
            'categoria' => 'Fotografía',
            'dia_semana' => 'Sábado',
            'hora_inicio' => '10:00',
            'duracion_minutos' => 90,
            'cupo' => 12,
            'precio' => 25000,
            'fecha_inicio' => '2026-12-22',
        ];

        $response = $this->postJson('/api/talleres', $datos);

        $response->assertStatus(201)
            ->assertJsonFragment(['nombre' => 'Fotografía Urbana']);
    }

    public function test_api_post_taller_con_datos_invalidos_responde_422(): void
    {
        $response = $this->postJson('/api/talleres', [
            'nombre' => '',
            'cupo' => 50,
            'precio' => -100,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['docente_id', 'nombre', 'cupo', 'precio'])
            ->assertJsonPath('errors.nombre.0', 'El campo nombre del taller es obligatorio.');
    }

    public function test_no_permite_precio_inferior_a_diez_mil(): void
    {
        $docente = Docente::factory()->create();

        $response = $this->post(route('talleres.store'), [
            'docente_id' => $docente->id,
            'nombre' => 'Cerámica',
            'descripcion' => 'Práctica',
            'categoria' => 'Artes',
            'dia_semana' => 'Martes',
            'hora_inicio' => '18:00',
            'duracion_minutos' => 90,
            'cupo' => 15,
            'precio' => 9999,
            'fecha_inicio' => '2026-12-20',
        ]);

        $response->assertSessionHasErrors('precio');
    }

    public function test_capitaliza_la_primera_letra_del_nombre_y_categoria(): void
    {
        $docente = Docente::factory()->create();

        $response = $this->post(route('talleres.store'), [
            'docente_id' => $docente->id,
            'nombre' => 'cerámica inicial',
            'descripcion' => 'Práctica',
            'categoria' => 'artes plásticas',
            'dia_semana' => 'Martes',
            'hora_inicio' => '18:00',
            'duracion_minutos' => 90,
            'cupo' => 15,
            'precio' => 20000,
            'fecha_inicio' => '2026-12-20',
        ]);

        $response->assertRedirect(route('talleres.index'));
        $this->assertDatabaseHas('talleres', [
            'nombre' => 'Cerámica inicial',
            'categoria' => 'Artes plásticas',
        ]);
    }

    public function test_no_permite_superponer_talleres_del_mismo_docente(): void
    {
        $docente = Docente::factory()->create();
        Taller::factory()->create([
            'docente_id' => $docente->id,
            'dia_semana' => 'Martes',
            'hora_inicio' => '18:00',
            'duracion_minutos' => 90,
        ]);

        $response = $this->post(route('talleres.store'), [
            'docente_id' => $docente->id,
            'nombre' => 'Pintura',
            'descripcion' => 'Práctica',
            'categoria' => 'Artes',
            'dia_semana' => 'Martes',
            'hora_inicio' => '19:00',
            'duracion_minutos' => 60,
            'cupo' => 10,
            'precio' => 15000,
            'fecha_inicio' => '2026-12-20',
        ]);

        $response->assertSessionHasErrors('hora_inicio');
        $this->assertDatabaseCount('talleres', 1);
    }

    public function test_inscripcion_rechaza_letras_en_el_telefono(): void
    {
        $taller = Taller::factory()->create();

        $response = $this->post(route('inscripciones.store', $taller), [
            'nombre_alumno' => 'Ana Pérez',
            'email' => 'ana.perez@example.com',
            'telefono' => '123abc456',
        ]);

        $response->assertSessionHasErrors('telefono');
        $this->assertDatabaseCount('inscripciones', 0);
    }
}
