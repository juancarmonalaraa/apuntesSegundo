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

$cliente = $_POST['cliente'] ?? '';
$salsa = $_POST['salsa'] ?? '';
$productoId = filter_input(INPUT_POST, 'producto_id', FILTER_VALIDATE_INT);
$cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

if (!is_string($cliente) || !is_string($salsa)) {
    exit('Datos de pedido no válidos.');
}
$cliente = trim($cliente);
if ($cliente === '' || strlen($cliente) > 60 ||
    !in_array($salsa, $salsas, true) ||
    $productoId === false || $productoId === null || $productoId < 1 ||
    $cantidad === false || $cantidad === null || $cantidad < 1 || $cantidad > 5) {
    exit('Datos de pedido no válidos.');
}

$repo = new KebabRepositorio(conectar()); ///ESTO
if ($repo->buscarProducto($productoId) === null) {
    exit('Datos de pedido no válidos.');
}
$repo->guardarPedido($cliente, $productoId, $cantidad, $salsa); /// Y ESTO SON LAS UNICAS LINEAS SIN CONTROL DE ERRORES, ES DECIR LO QUE HAY QUE HACER
header('Location: panel.php');
exit;
