<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();
// Leer kebab_salsa si existe, validarla y usar Yogur como valor por defecto.
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Nuevo pedido</title></head>
<body>
    <h1>Registrar pedido</h1>
    <!-- Crear formulario POST hacia guardar_pedido.php con:
         cliente (text), producto_id (select con $productos),
         cantidad (number 1..5) y salsa (select con $salsas).
         Si hay cookie válida, dejar seleccionada su salsa. -->
    <p><a href="panel.php">Volver al panel</a></p>
</body>
</html>
