<?php

declare(strict_types=1);

class MisionRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(?string $dificultad): array
    {
        // TODO: SELECT con filtro opcional :dificultad; ORDER BY id DESC.
        return [];
    }

    public function guardar(string $titulo, string $dificultad, int $recompensa): void
    {
        // TODO: INSERT preparado con completada = 0.
    }

    public function completar(int $id): void
    {
        // TODO: UPDATE ... WHERE id = :id AND completada = 0.
    }

    public function contarPendientes(): int
    {
        // TODO: COUNT(*) AS total de todas las misiones con completada = 0.
        return 0;
    }
}
