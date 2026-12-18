<?php

namespace App\Services;

class Cataleg
{
    /**
     * @var array<int, array{id: int, nom: string, preu: float}>
     */
    private array $productes = [
        ['id' => 1, 'nom' => 'Samarreta', 'preu' => 15.0],
        ['id' => 2, 'nom' => 'Tassa', 'preu' => 8.5],
        ['id' => 3, 'nom' => 'Gorra', 'preu' => 12.0],
    ];

    /**
     * @return array<int, array{id: int, nom: string, preu: float}>
     */
    public function llistar(string $ordre = 'nom'): array
    {
        return collect($this->productes)->sortBy($ordre)->values()->all();
    }

    /**
     * @return array{id: int, nom: string, preu: float}|null
     */
    public function buscar(int $id): ?array
    {
        return collect($this->productes)->firstWhere('id', $id);
    }
}
