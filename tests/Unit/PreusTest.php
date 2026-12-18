<?php

namespace Tests\Unit;

use App\Services\Cataleg;
use App\Services\Preus;
use InvalidArgumentException;
use Tests\TestCase;

class PreusTest extends TestCase
{
    public function test_total_afegeix_el_21_per_cent_d_iva(): void
    {
        $preus = new Preus;

        $this->assertSame(121.0, $preus->total(100));
        $this->assertSame(10.29, $preus->total(8.5));
    }

    public function test_total_no_accepta_imports_negatius(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new Preus)->total(-5);
    }

    public function test_total_cistella_suma_els_productes_amb_iva(): void
    {
        $total = (new Preus)->totalCistella([
            ['preu' => 100, 'quantitat' => 2],
            ['preu' => 10, 'quantitat' => 1],
        ]);

        $this->assertSame(254.1, $total);
    }

    public function test_cataleg_ordena_per_nom_i_busca_per_id(): void
    {
        $cataleg = new Cataleg;

        $this->assertSame(['Gorra', 'Samarreta', 'Tassa'], array_column($cataleg->llistar(), 'nom'));
        $this->assertSame('Tassa', $cataleg->buscar(2)['nom']);
        $this->assertNull($cataleg->buscar(99));
    }
}
