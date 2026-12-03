<?php
declare(strict_types=1);

class KebabRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /** @return array<int,array<string,mixed>> */
    public function listarProductos(): array
    {
        $sql = 'SELECT id, nombre, categoria, precio
                FROM producto
                ORDER BY nombre';
        return $this->pdo->query($sql)->fetchAll();
        // COMPLETAR SOLO SQL 1: id, nombre, categoria y precio de
        // todos los productos, ordenados por nombre ascendente.
    }

    /** @return array<string,mixed>|null */
    public function buscarProducto(int $id): ?array
    {
        // COMPLETAR SOLO SQL 2: obtener por id el producto con sus
        // cuatro columnas. Debe utilizarse el placeholder :id.
        $sql = 'SELECT 1 WHERE 1 = 0';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        $producto = $stmt->fetch();
        return $producto === false ? null : $producto;
    }

    public function guardarPedido(string $cliente, int $productoId, int $cantidad, string $salsa): void
    {
        // COMPLETAR SOLO SQL 3: INSERT sobre pedido, con cuatro
        // placeholders ? en el orden de los argumentos de execute().
        $sql = 'INSERT INTO pedido (cliente, producto_id, cantidad, salsa) VALUES (?, ?, ?, ?)';
    }

    /** @return array<int,array<string,mixed>> */
    public function listarPedidos(): array
    {
        // COMPLETAR SOLO SQL 4: id y cliente del pedido, nombre
        // del producto como "producto", cantidad y salsa.
        // Utilizar INNER JOIN y ordenar por id de pedido descendente.
        $sql = 'SELECT p.id, p.cliente, pr.nombre AS producto, p.cantidad, p.salsa
        FROM pedido p
        INNER JOIN producto pr ON p.producto_id = pr.id
        ORDER BY p.id DESC';
        return $this->pdo->query($sql)->fetchAll();
    }
}


