<?php

namespace Tests\Feature;

use Tests\TestCase;

class BotigaApiTest extends TestCase
{
    public function test_health_respon_ok(): void
    {
        $this->getJson('/api/health')->assertOk()->assertJson(['estat' => 'ok']);
    }

    public function test_llista_de_productes(): void
    {
        $this->getJson('/api/productes')->assertOk()->assertJsonCount(3);
    }

    public function test_producte_amb_preu_amb_iva(): void
    {
        $this->getJson('/api/productes/1')->assertOk()->assertJson(['nom' => 'Samarreta', 'preuAmbIva' => 18.15]);
    }

    public function test_producte_inexistent_retorna_404(): void
    {
        $this->getJson('/api/productes/99')->assertNotFound();
    }

    public function test_total_de_la_cistella(): void
    {
        $this->postJson('/api/cistella', ['productes' => [['preu' => 100, 'quantitat' => 2]]])
            ->assertOk()
            ->assertJson(['total' => 242]);
    }

    public function test_cistella_amb_import_negatiu_retorna_400(): void
    {
        $this->postJson('/api/cistella', ['productes' => [['preu' => -1, 'quantitat' => 1]]])
            ->assertStatus(400);
    }

    public function test_factura_en_pdf(): void
    {
        $this->postJson('/api/factura', ['productes' => [['preu' => 10, 'quantitat' => 1]]])
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }
}
