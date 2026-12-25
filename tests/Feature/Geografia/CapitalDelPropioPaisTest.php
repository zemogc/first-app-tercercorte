<?php

namespace Tests\Feature\Geografia;

use App\Models\Departamento;
use App\Models\Municipio;
use App\Models\Pais;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CapitalDelPropioPaisTest extends TestCase
{
    use RefreshDatabase;

    private Pais $colombia;

    private Municipio $bogota;

    private Municipio $lima;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());

        $this->colombia = Pais::factory()->create(['pais_codi' => 'COL', 'pais_nomb' => 'Colombia']);
        $peru = Pais::factory()->create(['pais_codi' => 'PER', 'pais_nomb' => 'Perú']);
        $this->bogota = Municipio::factory()->for(Departamento::factory()->for($this->colombia))->create(['muni_nomb' => 'Bogotá']);
        $this->lima = Municipio::factory()->for(Departamento::factory()->for($peru))->create(['muni_nomb' => 'Lima']);
    }

    public function test_no_se_asigna_como_capital_un_municipio_de_otro_pais(): void
    {
        $this->put('/paises/COL', ['pais_nomb' => 'Colombia', 'pais_capi' => $this->lima->muni_codi])
            ->assertSessionHasErrors(['pais_capi' => 'La capital debe ser un municipio de este país.']);
        $this->assertNull($this->colombia->fresh()->pais_capi);

        $this->put('/paises/COL', ['pais_nomb' => 'Colombia', 'pais_capi' => $this->bogota->muni_codi])
            ->assertSessionHasNoErrors();
        $this->assertSame($this->bogota->muni_codi, $this->colombia->fresh()->pais_capi);
    }

    public function test_un_pais_nuevo_no_toma_como_capital_un_municipio_ajeno(): void
    {
        $this->post('/paises', ['pais_codi' => 'ECU', 'pais_nomb' => 'Ecuador', 'pais_capi' => $this->bogota->muni_codi])
            ->assertSessionHasErrors('pais_capi');
        $this->assertDatabaseMissing('tb_pais', ['pais_codi' => 'ECU']);
    }

    public function test_los_formularios_solo_ofrecen_municipios_del_pais(): void
    {
        $this->get('/paises/COL/edit')->assertOk()->assertSee('Bogotá')->assertDontSee('Lima');
        $this->get('/paises/create')->assertOk()->assertDontSee('Bogotá')->assertDontSee('Lima');
    }
}
