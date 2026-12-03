<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();
// Leer las dos cookies y aplicar los valores por defecto.
// Convertir la cookie de favoritos mediante json_decode(..., true).
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Mis preferencias</title></head>
<body>
    <h1>Mis preferencias</h1>
    <!-- Crear formulario POST a guardar_preferencias.php.
         Salsa habitual: select name="salsa" con $salsas.
         Favoritos: una casilla por producto, name="favoritos[]" y value=id.
         Recuperar selecciones previas con las cookies. -->
    <p><a href="panel.php">Volver al panel</a></p>
</body>
</html>
