<?php
namespace App\Datos;

class Catalogo
{
    public static function todos(): array
    {
        return [
            ['id' => 1, 'nombre' => 'Lote de dulces', 'precio' => 12, 'tipo' => 'normal'],
            ['id' => 2, 'nombre' => 'Cesta de Navidad', 'precio' => 25, 'tipo' => 'especial'],
            ['id' => 3, 'nombre' => 'Lote de manualidades', 'precio' => 16, 'tipo' => 'normal'],
        ];
    }

    public static function buscar(int $id): ?array
    {
        foreach (self::todos() as $regalo) {
            if ($regalo['id'] === $id) {
                return $regalo;
            }
        }
        return null;
    }
}
