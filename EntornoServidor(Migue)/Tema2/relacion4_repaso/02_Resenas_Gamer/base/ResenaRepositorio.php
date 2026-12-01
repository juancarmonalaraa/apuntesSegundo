<?php

declare(strict_types=1);

class ResenaRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listarVideojuegos(): array
    {
        // TODO: SELECT id, titulo, plataforma; ORDER BY titulo ASC.
        return [];
    }

    public function listarResenas(?string $plataforma): array
    {
        // TODO: INNER JOIN resena/videojuego; ORDER BY resena.id DESC.
        // Si hay filtro, WHERE videojuego.plataforma = ? y execute([$plataforma]).
        return [];
    }

    public function guardar(int $videojuegoId, string $autor, int $nota, string $comentario): bool
    {
        // TODO: SELECT para comprobar que existe el videojuego.
        // Si no existe, return false; si existe, INSERT preparado y return true.
        return false;
    }
}
