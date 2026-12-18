<?php

namespace App\Services;

use InvalidArgumentException;

class Preus
{
    public const IVA = 0.21;

    /**
     * Retorna el preu amb IVA, arrodonit a 2 decimals.
     */
    public function total(float $importSenseIva): float
    {
        if ($importSenseIva < 0) {
            throw new InvalidArgumentException("L'import ha de ser un número positiu");
        }

        return round($importSenseIva * (1 + self::IVA), 2);
    }

    /**
     * Suma els preus amb IVA d'una llista de productes.
     *
     * @param  array<int, array{preu: float|int, quantitat: int}>  $productes
     */
    public function totalCistella(array $productes): float
    {
        $total = 0.0;

        foreach ($productes as $producte) {
            $total += $this->total((float) $producte['preu']) * (int) $producte['quantitat'];
        }

        return round($total, 2);
    }
}
