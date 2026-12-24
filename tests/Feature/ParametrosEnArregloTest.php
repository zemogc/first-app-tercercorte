<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\GeografiaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Un parámetro de búsqueda enviado como arreglo (?q[]=x) no debe dar un error 500:
 * se ignora y el listado se muestra sin filtrar.
 */
class ParametrosEnArregloTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_api_ignora_la_busqueda_en_arreglo(): void
    {
        $this->seed(GeografiaSeeder::class);

        foreach (['paises', 'departamentos', 'municipios', 'comunas'] as $recurso) {
            $this->getJson("/api/{$recurso}?q[]=cali")->assertOk();
        }

        $this->getJson('/api/paises?q[]=colombia')->assertJsonPath('meta.total', 8);
    }

    public function test_la_api_ignora_el_pais_en_arreglo(): void
    {
        $this->seed(GeografiaSeeder::class);

        $this->getJson('/api/departamentos?pais[]=col')->assertOk();
        $this->getJson('/api/municipios?pais[]=col')->assertOk();
    }

    public function test_el_asistente_ignora_la_pregunta_en_arreglo(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/asistente?q[]=hola')->assertOk();
    }

    public function test_los_listados_web_ignoran_la_busqueda_en_arreglo(): void
    {
        $this->seed(GeografiaSeeder::class);
        $this->actingAs(User::factory()->create());

        foreach (['paises', 'departamentos', 'municipios', 'comunas'] as $recurso) {
            $this->get("/{$recurso}?q[]=cali")->assertOk();
        }
    }
}
