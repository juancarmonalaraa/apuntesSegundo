<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

// Leer salsa y favoritos[] del formulario (si no hay checkbox, usar []).
// Validar salsa y cada ID de favorito contra la tabla producto.
// Convertir los favoritos a IDs enteros, sin duplicados.
// Crear las cookies kebab_salsa y kebab_favoritos (esta última con
// json_encode($favoritos)) con caducidad de 7 días, path=/, httponly y samesite=Lax.
// Redirigir a panel.php.

$borrar = ['expires' => time() - 3600, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax'];
setcookie('kebab_salsa', '', $borrar);
setcookie('kebab_favoritos', json_encode($favoritos), $borrar);
header('Location: panel.php');