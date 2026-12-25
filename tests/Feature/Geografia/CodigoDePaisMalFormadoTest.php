<?php

namespace Tests\Feature\Geografia;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CodigoDePaisMalFormadoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_codigo_enviado_como_arreglo_es_un_error_de_validacion_y_no_un_500(): void
    {
        $this->post('/paises', ['pais_codi' => ['COL'], 'pais_nomb' => 'Colombia'])
            ->assertRedirect()
            ->assertSessionHasErrors('pais_codi');

        $this->assertDatabaseCount('tb_pais', 0);
    }

    public function test_codigo_con_letras_no_ascii_se_rechaza(): void
    {
        $this->post('/paises', ['pais_codi' => 'ñol', 'pais_nomb' => 'Españolia'])
            ->assertSessionHasErrors('pais_codi');

        $this->assertDatabaseCount('tb_pais', 0);
    }

    public function test_un_codigo_valido_en_minusculas_se_sigue_aceptando(): void
    {
        $this->post('/paises', ['pais_codi' => ' bra ', 'pais_nomb' => 'Brasil'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('tb_pais', ['pais_codi' => 'BRA', 'pais_nomb' => 'Brasil']);
    }
}
