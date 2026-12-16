<?php
namespace App\Datos;

class Catalogo
{
    public static function todos(): array
    {
        return [
            ['id' => 1, 'titulo' => 'La estrella perdida', 'hora' => '17:00', 'tipo' => 'familiar', 'general' => 8, 'reducida' => 5],
            ['id' => 2, 'titulo' => 'Noche de invierno', 'hora' => '19:00', 'tipo' => 'normal', 'general' => 10, 'reducida' => 7],
            ['id' => 3, 'titulo' => 'Aventura en la nieve', 'hora' => '20:30', 'tipo' => 'familiar', 'general' => 9, 'reducida' => 6],
        ];
    }

    public static function buscar(int $id): ?array
    {
        foreach (self::todos() as $sesion) {
            if ($sesion['id'] === $id) {
                return $sesion;
            }
        }
        return null;
    }
}
