<?php
namespace App\Datos;
class Catalogo
{
    public static function todos(): array
    {
        return [
            ['id' => 1, 'titulo' => 'La Estrella perdida', 'hora' => '17:00', 'tipo'=> 'familiar', 'general' => 8, 'reducida' => 5],
            ['id' => 2, 'titulo' => 'Noche de Invierno', 'hora' => '19:00', 'tipo'=> 'normal', 'general' => 10, 'reducida' => 7],       
            ['id' => 2, 'titulo' => 'Aventura en la nieve', 'hora' => '20:30', 'tipo'=> 'familiar', 'general' => 9, 'reducida' => 6]
            ];
    }
    public static function buscar(int $id): ?array
    {
        foreach (self::todos() as $pelicula) {
            if ($pelicula['id'] === $id) {
                return $pelicula;
            }
        }
        return null;
    }
}