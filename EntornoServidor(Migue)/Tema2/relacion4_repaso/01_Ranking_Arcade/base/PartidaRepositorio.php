<?php

declare(strict_types=1);

class PartidaRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(?string $juego): array
    {
        // TODO: SELECT id, alias_jugador, juego y puntos.
        // Filtro opcional por $juego; ordenar puntos DESC, id DESC; LIMIT 10.
        return [];
    }

    public function guardar(string $alias, string $juego, int $puntos): void
    {
        // TODO: INSERT preparado; utilizar :alias, :juego y :puntos.
    }
}
