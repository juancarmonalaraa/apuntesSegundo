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

// Leer los cuatro campos POST y validarlos en el servidor:
// cliente no vacío y hasta 60 bytes; producto_id entero positivo,
// que exista en producto; cantidad entera 1..5;
// salsa exactamente igual a una de $salsas.
// Ante cualquier error, salir con "Datos de pedido no válidos."
// Si son válidos, crear el repositorio, comprobar buscarProducto(),
// guardar con guardarPedido() y redirigir a panel.php.
